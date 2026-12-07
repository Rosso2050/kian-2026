<?php

namespace App\Http\Controllers;

use App\Entities\Product;
use App\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\JsonResponse;

class UserContractController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function status($id, $status)
    {
        $user = User::findorfail($id);
        if (!isset(UserContractStatus[$status])) {
            return back()->withErrors(['error']);
        }

        if (
            (int) $status === 2
            && $user->primaryNode
            && (int) $user->primaryNode->active === 6
            && empty($user->contract_file)
        ) {
            return back()->withErrors([
                'contract_file' => __('lang.transferred_contract_file_required'),
            ]);
        }

        $user->update(['contract_status' => $status]);
        return back()->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function transferredContractFile(Request $request, $userId)
    {
        $request->validate([
            'contract_file' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $user = User::query()
            ->whereHas('primaryNode', function ($q) {
                $q->where('active', 6);
            })
            ->findOrFail($userId);

        $directory = public_path('contracts');
        if (!\File::exists($directory)) {
            \File::makeDirectory($directory, 0755, true);
        }

        if (!empty($user->contract_file)) {
            $oldFile = $directory . DIRECTORY_SEPARATOR . $user->contract_file;
            if (\File::exists($oldFile) && \File::isFile($oldFile)) {
                \File::delete($oldFile);
            }
        }

        $file = $request->file('contract_file');
        $extension = strtolower($file->getClientOriginalExtension());
        $fileName = 'transfer_contract_' . $user->id . '_' . time() . '.' . $extension;
        $file->move($directory, $fileName);

        $user->update(['contract_file' => $fileName]);

        return back()->with('flash_message', __('lang.transferred_contract_file_saved'));
    }

    public function contract_file(Request $request)
    {
        $item = User::findorfail($request->user_id);
        $valid = ['jpg', 'jpeg', 'png'];

        if ($request->has('file')) {
            if ($request->has('file')) {
                $image = $request->file('file');

                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_photo = (public_path() . '/contracts/' . $item->contract_file);
                    if (file_exists($file_photo)) {
                        \File::delete($file_photo);
                    }
                    $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/contracts');
                    $image->move($destinationPath, $name_photo);
                    $item->contract_file = $name_photo;
                    $item->save();
                    $item->update(['contract_status' => 2]);
                    \Session::flash('flash_message', __('lang.data_has_been_saved'));
                    return back();
                }
            }
        }
        return back()->withErrors(['error']);

    }

    public function index($status)
    {

        $searchFields = Input::get('searchFields');
        $search = Input::get('search');

        $query = User::query()
            ->whereHas('orders')
            ->where('contract_status', $status)
            ->where(function ($q) {
                $q->whereNull('block')->orWhere('block', '!=', 1);
            });

        // New buyers appear in contracts only after voice recording is uploaded (if their country group requires it)
        if ((int) $status === 0) {
            $query->where(function ($q) {
                $q->whereHas('voiceRecording')
                    ->orWhereHas('countryGroup', function ($cg) {
                        $cg->where('require_voice_recording', false);
                    });
            });
        }

        if (!is_null($search) && !is_null($searchFields)) {
            $query->where($searchFields, 'LIKE', '%' . $search . '%');
        }

        $data = $query->orderBy('timestamp', 'desc')
            ->paginate(100, ['id', 'fullname', 'ref_id', 'mobile', 'contract_status', 'contract_file', 'created_at']);

        $searchOptions = [
            'ref_id' => 'IR',
            'fullname' => 'Full Name',
            'mobile' => 'Mobile',
            'national_id' => 'National ID',
            'email' => 'E-mail'
        ];

        return view('system.user_contracts.index', compact('data', 'status', 'searchOptions'));
    }

    public function transferredContract($userId)
    {
        $user = User::query()
            ->withCount('activeNodes')
            ->whereHas('primaryNode', function ($q) {
                $q->where('active', 6);
            })
            ->findOrFail($userId);

        $targetBv = ((int) $user->active_nodes_count) * BVActivationFee;
        $transferPackage = $this->closestTransferPackage($this->transferPackages(), $targetBv);

        return view('system.user_contracts.transferred_contract', compact(
            'user',
            'transferPackage',
            'targetBv'
        ));
    }

    private function transferPackages()
    {
        $baseQuery = Product::query()
            ->whereIn('product_type', [1, 2])
            ->whereNotNull('product_bv')
            ->where('product_bv', '>', 0);

        $packages = (clone $baseQuery)
            ->where('hide', 0)
            ->orderBy('product_bv')
            ->get();

        return $packages->isNotEmpty()
            ? $packages
            : $baseQuery->orderBy('product_bv')->get();
    }

    private function closestTransferPackage($packages, $targetBv)
    {
        return $packages->sortBy(function ($package) use ($targetBv) {
            return sprintf(
                '%012.3f-%012.3f',
                abs(((float) $package->product_bv) - $targetBv),
                (float) $package->product_bv
            );
        })->first();
    }

    public function contract($user_id)
    {

        $user = User::find($user_id);

        $order = $user->orders->first();

        return view('system.user_contracts.contract', compact('user', 'order'));


        ////////////////////////////////////////////////////////
        $options = new  Options();
        $options->setIsRemoteEnabled(true);
        $dompdf = new Dompdf();

//        return view('system.visits.labs_pdf', compact('visit'));
        $view = view::make('system.user_contracts.contract', compact('order'))->render();
        $dompdf->load_html($view, "UTF-8");
        $dompdf->render();
        $dompdf->setPaper('A4', 'portrait');
//        dd($dompdf);
        $download = !is_null(Input::get('download')) ? Input::get('download') : false;
        $dompdf->stream('contract', array("Attachment" => $download));
        return new JsonResponse($dompdf);
    }

    public function contract_print(Request $request)
    {
        $item = User::findorfail($request->id);

        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }
}
