<?php

namespace App\Http\Controllers;

use App\Entities\Order;
use App\Entities\Refund;
use App\Entities\RefundUserAcknowledgment;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class RefundUsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));

        $refundStats = DB::table('orders')
            ->join('refunds', 'refunds.order_id', '=', 'orders.id')
            ->select('orders.user_id')
            ->selectRaw('COUNT(DISTINCT refunds.order_id) as refund_orders_count')
            ->selectRaw('MAX(refunds.refund_date) as last_refund_date')
            ->groupBy('orders.user_id');

        $query = User::query()
            ->joinSub($refundStats, 'refund_stats', function ($join) {
                $join->on('users.id', '=', 'refund_stats.user_id');
            })
            ->leftJoin('refund_user_acknowledgments as rua', 'rua.user_id', '=', 'users.id')
            ->select(
                'users.id',
                'users.fullname',
                'users.ref_id',
                'users.national_id',
                'users.mobile',
                'users.address',
                'refund_stats.refund_orders_count',
                'refund_stats.last_refund_date',
                'rua.voice_recording',
                'rua.transfer_image',
                'rua.signed_acknowledgment'
            )
            ->orderByDesc('refund_stats.last_refund_date');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.fullname', 'like', '%' . $search . '%')
                    ->orWhere('users.ref_id', 'like', '%' . $search . '%')
                    ->orWhere('users.national_id', 'like', '%' . $search . '%')
                    ->orWhere('users.mobile', 'like', '%' . $search . '%');
            });
        }

        if ($request->input('has_voice') === '1') {
            $query->whereNotNull('rua.voice_recording');
        } elseif ($request->input('has_voice') === '0') {
            $query->where(function ($q) {
                $q->whereNull('rua.voice_recording')->orWhereNull('rua.id');
            });
        }

        if ($request->input('has_image') === '1') {
            $query->whereNotNull('rua.transfer_image');
        } elseif ($request->input('has_image') === '0') {
            $query->where(function ($q) {
                $q->whereNull('rua.transfer_image')->orWhereNull('rua.id');
            });
        }

        if ($request->input('has_signed') === '1') {
            $query->whereNotNull('rua.signed_acknowledgment');
        } elseif ($request->input('has_signed') === '0') {
            $query->where(function ($q) {
                $q->whereNull('rua.signed_acknowledgment')->orWhereNull('rua.id');
            });
        }

        $users = $query->paginate(25)->appends($request->query());

        return view('system.refund_users.index', compact('users', 'search'));
    }

    public function show(int $userId)
    {
        $user = $this->findRefundedUserOrFail($userId);
        $acknowledgment = RefundUserAcknowledgment::query()->firstOrCreate(['user_id' => $user->id]);

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->whereIn('id', Refund::query()->select('order_id')->distinct())
            ->orderByDesc('timestamp')
            ->get();

        $refundSummaries = Refund::query()
            ->whereIn('order_id', $orders->pluck('id'))
            ->select('order_id')
            ->selectRaw('SUM(amount) as total_amount')
            ->selectRaw('MAX(refund_date) as last_refund_date')
            ->groupBy('order_id')
            ->get()
            ->keyBy('order_id');

        return view('system.refund_users.show', compact('user', 'acknowledgment', 'orders', 'refundSummaries'));
    }

    public function uploadVoice(Request $request, int $userId)
    {
        $user = $this->findRefundedUserOrFail($userId);

        $request->validate([
            'voice_recording' => 'required|file|max:20480',
        ]);

        $acknowledgment = RefundUserAcknowledgment::query()->firstOrCreate(['user_id' => $user->id]);
        $file = $request->file('voice_recording');
        $fileName = 'voice_' . $user->id . '_' . time() . '.' . strtolower($file->getClientOriginalExtension());
        $path = public_path('uploads/refund_users/voice');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        if ($acknowledgment->voice_recording) {
            $this->deletePublicFile(public_path('uploads/refund_users/voice/' . $acknowledgment->voice_recording));
        }

        $file->move($path, $fileName);
        $acknowledgment->voice_recording = $fileName;
        $acknowledgment->uploaded_by_admin_id = Auth::id();
        $acknowledgment->save();

        return back()->with('flash_message', __('lang.refund_users_voice_saved'));
    }

    public function uploadTransferImage(Request $request, int $userId)
    {
        $user = $this->findRefundedUserOrFail($userId);

        $request->validate([
            'transfer_image' => 'required|image|max:5120',
        ]);

        $acknowledgment = RefundUserAcknowledgment::query()->firstOrCreate(['user_id' => $user->id]);
        $file = $request->file('transfer_image');
        $valid = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, $valid, true)) {
            return back()->withErrors([__('lang.refund_users_invalid_image')]);
        }

        $fileName = 'transfer_' . $user->id . '_' . time() . '.' . $ext;
        $path = public_path('uploads/refund_users/transfers');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        if ($acknowledgment->transfer_image) {
            $this->deletePublicFile(public_path('uploads/refund_users/transfers/' . $acknowledgment->transfer_image));
        }

        $file->move($path, $fileName);
        $acknowledgment->transfer_image = $fileName;
        $acknowledgment->uploaded_by_admin_id = Auth::id();
        $acknowledgment->save();

        return back()->with('flash_message', __('lang.refund_users_image_saved'));
    }

    public function uploadSignedAcknowledgment(Request $request, int $userId)
    {
        $user = $this->findRefundedUserOrFail($userId);

        $request->validate([
            'signed_acknowledgment' => 'required|file|max:10240',
        ]);

        $acknowledgment = RefundUserAcknowledgment::query()->firstOrCreate(['user_id' => $user->id]);
        $file = $request->file('signed_acknowledgment');
        $valid = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, $valid, true)) {
            return back()->withErrors([__('lang.refund_users_invalid_signed')]);
        }

        $fileName = 'signed_' . $user->id . '_' . time() . '.' . $ext;
        $path = public_path('uploads/refund_users/signed');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        if ($acknowledgment->signed_acknowledgment) {
            $this->deletePublicFile(public_path('uploads/refund_users/signed/' . $acknowledgment->signed_acknowledgment));
        }

        $file->move($path, $fileName);
        $acknowledgment->signed_acknowledgment = $fileName;
        $acknowledgment->uploaded_by_admin_id = Auth::id();
        $acknowledgment->save();

        return back()->with('flash_message', __('lang.refund_users_signed_saved'));
    }

    public function print(int $userId)
    {
        $user = $this->findRefundedUserOrFail($userId);

        $lastRefundDate = Refund::query()
            ->join('orders', 'orders.id', '=', 'refunds.order_id')
            ->where('orders.user_id', $user->id)
            ->max('refunds.refund_date');

        $date = $lastRefundDate
            ? Carbon::parse($lastRefundDate)->format('Y-m-d')
            : Carbon::now(TIMEZONE)->format('Y-m-d');

        return view('system.refund_users.print', compact('user', 'date'));
    }

    protected function findRefundedUserOrFail(int $userId): User
    {
        $exists = DB::table('orders')
            ->join('refunds', 'refunds.order_id', '=', 'orders.id')
            ->where('orders.user_id', $userId)
            ->exists();

        abort_unless($exists, 404);

        return User::query()->findOrFail($userId);
    }

    protected function deletePublicFile(?string $fullPath): void
    {
        if (!$fullPath || !File::exists($fullPath) || !File::isFile($fullPath)) {
            return;
        }

        File::delete($fullPath);
    }
}
