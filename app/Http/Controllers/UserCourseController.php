<?php

namespace App\Http\Controllers;

use App\Entities\Course;
use App\Entities\UserCourse;
use App\Entities\UserCourseContactProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class UserCourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function activate_store(Request $request)
    {
        $this->validate($request, [
            'fullname' => 'required|string',
            'id' => 'required|exists:user_courses',
        ]);

        $item = UserCourse::findorfail($request->id);
        $request->merge(['status' => 1]);
        $item->update($request->all());
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function activate_draw($id)
    {
        $item = UserCourse::findorfail($id);
        $html = '<div class="modal-header" style="justify-content: unset;">
                <button type="button" class="btn btn-danger pull-right" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true" class="btn btn-danger" >&times;</span></button>
                <h4 id="general_modal_title">' . __('lang.activate_course') . '[ ' . $item->user->fullname . ']   ' . $item->user->ref_id . '</h4>
            </div>
           <form action="' . route('admin.user_course.activate') . '" method="post" enctype="multipart/form-data">
            <div id="general_modal_body" class="modal-body"><input type="hidden" name="id" value="' . $id . '">
            ' . csrf_field() . '
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="fullname">' . __('lang.fullname') . '</label>
                            <input type="text" class="form-control"
                                   name="fullname" id="fullname"  placeholder="اسم الطالب باللغة الانجليزية"
                                   required>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" id="pinCode_submit" class="btn btn-danger">' . __('lang.submit') . '</button>
            </div>
            </form>';
        return json_encode($html);

    }

    public function new_users()
    {
        $search = Input::get('search');
        $courseId = Input::get('course_id');

        $query = UserCourse::query();
        $query->where('status', 0);

        if (!is_null($search)) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('fullname', 'LIKE', '%' . $search . '%');
                $q->orwhere('national_id', 'LIKE', '%' . $search . '%');
                $q->orwhere('ref_id', 'LIKE', '%' . $search . '%');
            });
        }

        if (!empty($courseId)) {
            $query->where('course_id', $courseId);
        }

        $data = $query->orderBy('updated_at', 'desc')
            ->with(['course:id,title', 'order', 'user:users.id,mobile,fullname,ref_id', 'contactProofs.admin'])
            ->paginate(100)
            ->appends(request()->query());

        $courses = Course::orderBy('title', 'asc')->get(['id', 'title']);

        return view('system.user_course.new_users', compact('data', 'courses'));
    }

    public function activated_users()
    {
        $search = Input::get('search');
        $status = Input::get('status');
        $courseId = Input::get('course_id');

        $query = UserCourse::query();

        if (!is_null($search)) {
            $query->where('status', '>', 0);
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('fullname', 'LIKE', '%' . $search . '%');
                $q->orwhere('national_id', 'LIKE', '%' . $search . '%');
                $q->orwhere('ref_id', 'LIKE', '%' . $search . '%');
            });
        } else {
            if (!is_null($status)) {
                $query->where('status', $status);
            } else {
                $query->where('status', '>', 0);
            }
        }

        if (!empty($courseId)) {
            $query->where('course_id', $courseId);
        }

        $data = $query->orderBy('updated_at', 'desc')
            ->with(['course:id,title', 'order', 'user:users.id,fullname,mobile,ref_id', 'contactProofs.admin'])
            ->paginate(100)
            ->appends(request()->query());

        $courses = Course::orderBy('title', 'asc')->get(['id', 'title']);

        return view('system.user_course.activated_users', compact('data', 'courses'));
    }

    public function change_status(Request $request)
    {
        $item = UserCourse::findorfail($request->id);
        $item->status = $request->status;
        $item->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    /**
     * Draw contact proofs modal content HTML for general_modal
     */
    public function contact_proofs_draw($id)
    {
        $item = UserCourse::with(['contactProofs.admin', 'user', 'course'])->findOrFail($id);
        $type = 'user_course';
        $uploadUrl = route('admin.user_course.contact_proofs.upload', $item->id);
        $deleteBaseUrl = url('/admin/user_course/contact-proofs');
        $drawFn = 'course_contact_proof_draw(' . $item->id . ')';
        $courseTitle = $item->course ? getDataOfLang($item->course->title) : '';
        $userName = $item->user ? $item->user->fullname : $item->fullname;
        $userRef = $item->user ? $item->user->ref_id : '';
        $proofs = $item->contactProofs;

        $html = view('system.user_course.partials.contact_proofs_modal_content', compact(
            'item', 'type', 'uploadUrl', 'deleteBaseUrl', 'drawFn', 'courseTitle', 'userName', 'userRef', 'proofs'
        ))->render();

        return response()->json($html);
    }

    /**
     * Get contact proofs for a UserCourse
     */
    public function get_contact_proofs($id)
    {
        $item = UserCourse::with(['contactProofs.admin', 'user', 'course'])->findOrFail($id);
        $proofs = $item->contactProofs->map(function ($proof) {
            return [
                'id' => $proof->id,
                'image_url' => $proof->image_url,
                'notes' => $proof->notes,
                'admin_name' => $proof->admin ? $proof->admin->fullname : '-',
                'created_at' => $proof->created_at ? $proof->created_at->format('Y-m-d H:i') : '',
            ];
        });

        return response()->json([
            'success' => true,
            'user_name' => $item->user ? $item->user->fullname : $item->fullname,
            'user_ref_id' => $item->user ? $item->user->ref_id : '',
            'course_title' => $item->course ? getDataOfLang($item->course->title) : '',
            'proofs' => $proofs,
        ]);
    }

    /**
     * Upload one or more contact proofs for a UserCourse
     */
    public function upload_contact_proofs(Request $request, $id)
    {
        $item = UserCourse::findOrFail($id);

        $this->validate($request, [
            'images' => 'required|array|min:1',
            'images.*' => 'required|mimes:jpeg,bmp,png,jpg,gif,webp|max:20000',
            'notes' => 'nullable|string|max:500',
        ]);

        $destinationPath = public_path('/uploads/course_contact_proofs');
        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $uploaded = [];
        foreach ($request->file('images') as $img) {
            if ($img && in_array(strtolower($img->getClientOriginalExtension()), ['jpeg', 'bmp', 'png', 'jpg', 'gif', 'webp'])) {
                $filename = uniqid('proof_') . '_' . time() . '.' . $img->getClientOriginalExtension();
                $img->move($destinationPath, $filename);

                $proof = UserCourseContactProof::create([
                    'user_course_id' => $item->id,
                    'image' => $filename,
                    'notes' => $request->notes,
                    'admin_id' => Auth::id(),
                ]);

                $uploaded[] = [
                    'id' => $proof->id,
                    'image_url' => $proof->image_url,
                    'notes' => $proof->notes,
                    'admin_name' => Auth::user() ? Auth::user()->fullname : '-',
                    'created_at' => $proof->created_at ? $proof->created_at->format('Y-m-d H:i') : '',
                ];
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('lang.data_has_been_saved'),
                'count' => $item->contactProofs()->count(),
                'proofs' => $uploaded,
            ]);
        }

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    /**
     * Delete a contact proof
     */
    public function delete_contact_proof(Request $request, $proofId)
    {
        $proof = UserCourseContactProof::findOrFail($proofId);
        $filePath = public_path('/uploads/course_contact_proofs/' . $proof->image);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        $userCourseId = $proof->user_course_id;
        $proof->delete();

        $remainingCount = $userCourseId ? UserCourseContactProof::where('user_course_id', $userCourseId)->count() : 0;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'remaining_count' => $remainingCount,
                'message' => __('lang.deleted_successfully') ?? 'Deleted successfully',
            ]);
        }

        return back()->with('success', __('lang.deleted_successfully') ?? 'Deleted successfully');
    }
}
