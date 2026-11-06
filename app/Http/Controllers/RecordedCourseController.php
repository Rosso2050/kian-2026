<?php

namespace App\Http\Controllers;

use App\Entities\RecordedCourse;
use App\Entities\RecordedCourseImage;
use App\Entities\RecordedCourseVideo;
use App\Entities\UserRecordedCourse;
use App\Entities\UserCourseContactProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class RecordedCourseController extends Controller
{
    public function index()
    {
        $courses = RecordedCourse::withCount(['videos', 'users', 'images'])->orderBy('created_at', 'desc')->get();
        return view('system.recorded_courses.index', compact('courses'));
    }

    public function users(Request $request)
    {
        $query = UserRecordedCourse::with(['user', 'recordedCourse', 'contactProofs.admin']);

        if ($request->filled('recorded_course_id')) {
            $query->where('recorded_course_id', $request->recorded_course_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('ref_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        $courses = RecordedCourse::all();

        return view('system.recorded_courses.users', compact('users', 'courses'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|array',
            'description' => 'nullable|array',
            'image' => 'sometimes|nullable|mimes:jpeg,bmp,png,jpg,gif,webp|max:20000',
            'pdf_file' => 'sometimes|nullable|mimes:pdf|max:51200',
            'pdf_title' => 'sometimes|nullable|string|max:255',
            'images.*' => 'sometimes|nullable|mimes:jpeg,bmp,png,jpg,gif,webp|max:20000',
            'has_live_sessions' => 'nullable|integer|min:0',
            'status' => 'nullable|integer|in:0,1',
        ]);

        $course = RecordedCourse::create([
            'title' => json_encode($request->title),
            'description' => json_encode($request->description ?? []),
            'status' => $request->status ?? 1,
            'has_live_sessions' => $request->has_live_sessions ?? 0,
        ]);

        // Main cover image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if (in_array(strtolower($image->getClientOriginalExtension()), ['jpeg', 'bmp', 'png', 'jpg', 'gif', 'webp'])) {
                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/courses');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }
                $image->move($destinationPath, $name_photo);
                $course->image = $name_photo;
                $course->save();
            }
        }

        // PDF file upload
        if ($request->hasFile('pdf_file')) {
            $pdf = $request->file('pdf_file');
            $name_pdf = uniqid() . time() . '.' . $pdf->getClientOriginalExtension();
            $destinationPath = public_path('/courses/pdf');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $pdf->move($destinationPath, $name_pdf);
            $course->pdf_file = $name_pdf;
            $course->pdf_title = $request->pdf_title ?: pathinfo($pdf->getClientOriginalName(), PATHINFO_FILENAME);
            $course->save();
        }

        // Multiple images upload
        if ($request->hasFile('images')) {
            $destinationPath = public_path('/courses/images');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            foreach ($request->file('images') as $img) {
                if ($img && in_array(strtolower($img->getClientOriginalExtension()), ['jpeg', 'bmp', 'png', 'jpg', 'gif', 'webp'])) {
                    $name_img = uniqid() . time() . '.' . $img->getClientOriginalExtension();
                    $img->move($destinationPath, $name_img);
                    RecordedCourseImage::create([
                        'recorded_course_id' => $course->id,
                        'image' => $name_img,
                        'title' => pathinfo($img->getClientOriginalName(), PATHINFO_FILENAME),
                    ]);
                }
            }
        }

        return back()->with('success', __('lang.data_has_been_saved'));
    }

    public function edit($id)
    {
        $course = RecordedCourse::with(['images', 'videos'])->findOrFail($id);
        return view('system.recorded_courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = RecordedCourse::findOrFail($id);

        $this->validate($request, [
            'title' => 'required|array',
            'description' => 'nullable|array',
            'image' => 'sometimes|nullable|mimes:jpeg,bmp,png,jpg,gif,webp|max:20000',
            'pdf_file' => 'sometimes|nullable|mimes:pdf|max:51200',
            'pdf_title' => 'sometimes|nullable|string|max:255',
            'images.*' => 'sometimes|nullable|mimes:jpeg,bmp,png,jpg,gif,webp|max:20000',
            'has_live_sessions' => 'nullable|integer|min:0',
            'status' => 'nullable|integer|in:0,1',
        ]);

        $course->title = json_encode($request->title);
        $course->description = json_encode($request->description ?? []);
        $course->status = $request->status ?? 1;
        $course->has_live_sessions = $request->has_live_sessions ?? 0;

        // Cover image update
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            if (in_array(strtolower($image->getClientOriginalExtension()), ['jpeg', 'bmp', 'png', 'jpg', 'gif', 'webp'])) {
                if ($course->image && File::exists(public_path('/courses/' . $course->image))) {
                    File::delete(public_path('/courses/' . $course->image));
                }
                $destinationPath = public_path('/courses');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }
                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $image->move($destinationPath, $name_photo);
                $course->image = $name_photo;
            }
        }

        // PDF file upload or replace
        if ($request->hasFile('pdf_file')) {
            $pdf = $request->file('pdf_file');
            if ($course->pdf_file && File::exists(public_path('/courses/pdf/' . $course->pdf_file))) {
                File::delete(public_path('/courses/pdf/' . $course->pdf_file));
            }
            $destinationPath = public_path('/courses/pdf');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $name_pdf = uniqid() . time() . '.' . $pdf->getClientOriginalExtension();
            $pdf->move($destinationPath, $name_pdf);
            $course->pdf_file = $name_pdf;
            $course->pdf_title = $request->pdf_title ?: pathinfo($pdf->getClientOriginalName(), PATHINFO_FILENAME);
        } elseif ($request->filled('pdf_title')) {
            $course->pdf_title = $request->pdf_title;
        }

        $course->save();

        // New multiple images upload
        if ($request->hasFile('images')) {
            $destinationPath = public_path('/courses/images');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            foreach ($request->file('images') as $img) {
                if ($img && in_array(strtolower($img->getClientOriginalExtension()), ['jpeg', 'bmp', 'png', 'jpg', 'gif', 'webp'])) {
                    $name_img = uniqid() . time() . '.' . $img->getClientOriginalExtension();
                    $img->move($destinationPath, $name_img);
                    RecordedCourseImage::create([
                        'recorded_course_id' => $course->id,
                        'image' => $name_img,
                        'title' => pathinfo($img->getClientOriginalName(), PATHINFO_FILENAME),
                    ]);
                }
            }
        }

        return redirect()->route('admin.recorded_courses.index')->with('success', __('lang.data_has_been_saved'));
    }

    public function delete_image($id, $imageId)
    {
        $image = RecordedCourseImage::where('recorded_course_id', $id)->findOrFail($imageId);
        $filePath = public_path('/courses/images/' . $image->image);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        $image->delete();

        return back()->with('success', __('lang.deleted_successfully') ?? 'Deleted successfully');
    }

    public function delete_pdf($id)
    {
        $course = RecordedCourse::findOrFail($id);
        if ($course->pdf_file) {
            $filePath = public_path('/courses/pdf/' . $course->pdf_file);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
            $course->pdf_file = null;
            $course->pdf_title = null;
            $course->save();
        }

        return back()->with('success', __('lang.deleted_successfully') ?? 'Deleted successfully');
    }

    public function videos($id)
    {
        $course = RecordedCourse::findOrFail($id);
        $videos = $course->videos()->orderBy('created_at', 'desc')->get();
        return view('system.recorded_courses.videos', compact('course', 'videos'));
    }

    public function videos_store(Request $request, $id)
    {
        $course = RecordedCourse::findOrFail($id);
        $this->validate($request, [
            'title' => 'required|string|max:255',
            'embed_iframe_code' => 'required|string',
        ]);
        RecordedCourseVideo::create([
            'recorded_course_id' => $course->id,
            'title' => $request->title,
            'embed_iframe_code' => $request->embed_iframe_code,
        ]);
        return back()->with('success', __('lang.data_has_been_saved'));
    }

    /**
     * Draw contact proofs modal content HTML for general_modal
     */
    public function contact_proofs_draw($id)
    {
        $item = UserRecordedCourse::with(['contactProofs.admin', 'user', 'recordedCourse'])->findOrFail($id);
        $type = 'recorded_course';
        $uploadUrl = route('admin.recorded_courses.contact_proofs.upload', $item->id);
        $deleteBaseUrl = url('/admin/recorded-courses/users/contact-proofs');
        $drawFn = 'recorded_course_contact_proof_draw(' . $item->id . ')';
        $courseTitle = $item->recordedCourse ? getDataOfLang($item->recordedCourse->title) : '';
        $userName = $item->user ? $item->user->fullname : '';
        $userRef = $item->user ? $item->user->ref_id : '';
        $proofs = $item->contactProofs;

        $html = view('system.user_course.partials.contact_proofs_modal_content', compact(
            'item', 'type', 'uploadUrl', 'deleteBaseUrl', 'drawFn', 'courseTitle', 'userName', 'userRef', 'proofs'
        ))->render();

        return response()->json($html);
    }

    /**
     * Get contact proofs for a UserRecordedCourse
     */
    public function get_contact_proofs($id)
    {
        $item = UserRecordedCourse::with(['contactProofs.admin', 'user', 'recordedCourse'])->findOrFail($id);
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
            'user_name' => $item->user ? $item->user->fullname : '-',
            'user_ref_id' => $item->user ? $item->user->ref_id : '',
            'course_title' => $item->recordedCourse ? getDataOfLang($item->recordedCourse->title) : '',
            'proofs' => $proofs,
        ]);
    }

    /**
     * Upload contact proofs for a UserRecordedCourse
     */
    public function upload_contact_proofs(Request $request, $id)
    {
        $item = UserRecordedCourse::findOrFail($id);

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
                    'user_recorded_course_id' => $item->id,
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
        $rcId = $proof->user_recorded_course_id;
        $proof->delete();

        $remainingCount = $rcId ? UserCourseContactProof::where('user_recorded_course_id', $rcId)->count() : 0;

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
