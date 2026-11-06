<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Repositories\SystemIssueRepository;
use App\Repositories\UserRepository;
use App\Entities\SystemIssue;
use App\Entities\User;
use App\Entities\Team;
use App\SystemIssueImage;
use App\SystemIssueRecording;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use DantSu\PHPImageEditor\Image;
use Carbon\Carbon;

class SystemIssueController extends Controller
{
    protected $systemIssueRepository;
    protected $userRepository;
    protected $breadcrumbs = [];
    protected $viewPrefix = 'system.system_issues.';

    public function __construct(SystemIssueRepository $systemIssueRepository, UserRepository $userRepository)
    {
        $this->systemIssueRepository = $systemIssueRepository;
        $this->userRepository = $userRepository;

        $this->breadcrumbs([
            'title' => 'System Issues Management',
            'url' => route('be.system-issues.index')
        ]);

        View::share('menu', $this->makeMenu('system_issues.menu.build'));
        View::share('navbarTitle', 'System Issues Management');
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = $this->systemIssueRepository->with(['user', 'team']);

        $query = $query->whereHas('user', function ($q) {
            $q->where(function ($qq) {
                $qq->whereNull('block')->orWhere('block', '!=', 1);
            });
        });

        $query = $this->applyFilters($query, $request);

        $systemIssues = $query->orderBy('created_at', 'desc')->paginate(15);
        $teams = Team::where('status', 1)->orderBy('title')->get();

        $this->breadcrumbs([
            'title' => 'All Issues',
            'url' => route('be.system-issues.index')
        ]);

        return view($this->viewPrefix . 'index', compact('systemIssues', 'teams'));
    }

    /**
     * Display a listing of system issues for refund users only.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function refundUsers(Request $request)
    {
        $query = $this->systemIssueRepository->with(['user', 'team']);

        $query = $query->whereHas('user', function ($q) {
            $q->where(function ($uq) {
                $uq->whereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('orders')
                        ->join('refunds', 'refunds.order_id', '=', 'orders.id')
                        ->whereColumn('orders.user_id', 'users.id');
                })->orWhereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('refund_user_acknowledgments')
                        ->whereColumn('refund_user_acknowledgments.user_id', 'users.id');
                });
            });
        });

        $query = $this->applyFilters($query, $request);

        $systemIssues = $query->orderBy('created_at', 'desc')->paginate(15);
        $teams = Team::where('status', 1)->orderBy('title')->get();

        $this->breadcrumbs([
            'title' => __('lang.refund_users_issues'),
            'url' => route('be.system-issues.refund-users')
        ]);

        return view($this->viewPrefix . 'refund_users', compact('systemIssues', 'teams'));
    }

    /**
     * Apply common search and filter parameters to the system issue query.
     *
     * @param mixed $query
     * @param Request $request
     * @return mixed
     */
    protected function applyFilters($query, Request $request)
    {
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query = $query->where('status', $request->status);
        }

        // Filter by user ref_id
        if ($request->has('user_ref_id') && $request->user_ref_id != '') {
            $query = $query->whereHas('user', function($q) use ($request) {
                $q->where('ref_id', 'like', '%' . $request->user_ref_id . '%');
            });
        }

        // Filter by leader ref_id or full name
        if ($request->has('leader_search') && $request->leader_search != '') {
            $query = $query->whereHas('leader', function($q) use ($request) {
                $q->where('ref_id', 'like', '%' . $request->leader_search . '%')
                  ->orWhere('fullname', 'like', '%' . $request->leader_search . '%');
            });
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query = $query->whereDate('created_at', '>=', Carbon::parse($request->date_from));
        }
        if ($request->has('date_to') && $request->date_to != '') {
            $query = $query->whereDate('created_at', '<=', Carbon::parse($request->date_to));
        }

        // Filter by problem details (description)
        if ($request->has('problem_details') && $request->problem_details != '') {
            $query = $query->where('description', 'like', '%' . $request->problem_details . '%');
        }

        // Filter by issue reason
        if ($request->has('issue_reason') && $request->issue_reason != '') {
            $query = $query->where('issue_reason', $request->issue_reason);
        }

        // Filter by team
        if ($request->has('team_id') && $request->team_id != '') {
            $query = $query->whereHas('team', function($q) use ($request) {
                $q->where('teams.id', $request->team_id);
            });
        }

        return $query;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $teams = Team::where('status', 1)->orderBy('title')->get();
        
        $this->breadcrumbs([
            'title' => 'Add New Issue',
            'url' => route('be.system-issues.create')
        ]);

        return view($this->viewPrefix . 'create', compact('teams'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'leader_id' => 'nullable|exists:users,id',
            'description' => 'required|string|min:10',
            'issue_reason' => 'nullable|string|in:عقود,كورس,منتجات,شحن,الكوتش,العمولات,مش عاوز يكمل شغل,أخرى',
            'solution_details' => 'nullable|string',
            'status' => 'required|in:new,solved',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'recordings.*' => 'nullable|mimes:mp3,wav,ogg,m4a,aac|max:51200'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            $systemIssue = $this->systemIssueRepository->create($request->all());

            // Handle image uploads
            if ($request->hasFile('images')) {
                $this->handleImageUploads($request->file('images'), $systemIssue->id);
            }

            // Handle recording uploads
            if ($request->hasFile('recordings')) {
                $this->handleRecordingUploads($request->file('recordings'), $systemIssue->id);
            }

            return redirect()->route('be.system-issues.index')
                           ->with('success', 'System issue created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error creating system issue: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $systemIssue = $this->systemIssueRepository->with(['user', 'leader', 'images', 'recordings', 'team'])->find($id);

            $this->breadcrumbs([
                'title' => 'Issue Details',
                'url' => route('be.system-issues.show', $id)
            ]);

            return view($this->viewPrefix . 'show', compact('systemIssue'));
        } catch (\Exception $e) {
            return redirect()->route('be.system-issues.index')
                           ->with('error', 'System issue not found.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $systemIssue = $this->systemIssueRepository->with(['images', 'recordings', 'leader', 'team'])->find($id);
            $teams = Team::where('status', 1)->orderBy('title')->get();

            $this->breadcrumbs([
                'title' => 'Edit Issue',
                'url' => route('be.system-issues.edit', $id)
            ]);

            return view($this->viewPrefix . 'edit', compact('systemIssue', 'teams'));
        } catch (\Exception $e) {
            return redirect()->route('be.system-issues.index')
                           ->with('error', 'System issue not found.');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'leader_id' => 'nullable|exists:users,id',
            'description' => 'required|string|min:10',
            'issue_reason' => 'nullable|string|in:عقود,كورس,منتجات,شحن,الكوتش,العمولات,مش عاوز يكمل شغل,أخرى',
            'solution_details' => 'nullable|string',
            'status' => 'required|in:new,solved',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'recordings.*' => 'nullable|mimes:mp3,wav,ogg,m4a,aac|max:51200'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            $this->systemIssueRepository->update($request->all(), $id);

            // Handle image uploads
            if ($request->hasFile('images')) {
                $this->handleImageUploads($request->file('images'), $id);
            }

            // Handle recording uploads
            if ($request->hasFile('recordings')) {
                $this->handleRecordingUploads($request->file('recordings'), $id);
            }

            return redirect()->route('be.system-issues.index')
                           ->with('success', 'System issue updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error updating system issue: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            // Find the system issue with its related files
            $systemIssue = $this->systemIssueRepository->with(['images', 'recordings'])->find($id);
            
            if (!$systemIssue) {
                return redirect()->route('be.system-issues.index')
                               ->with('error', 'System issue not found.');
            }

            // Delete all related images and their files
            foreach ($systemIssue->images as $image) {
                $filePath = public_path($image->image_path);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
                $image->delete();
            }

            // Delete all related recordings and their files
            foreach ($systemIssue->recordings as $recording) {
                $filePath = public_path($recording->file_path);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
                $recording->delete();
            }

            // Finally delete the system issue record
            $this->systemIssueRepository->delete($id);

            return redirect()->back()
                           ->with('success', 'System issue and all related files deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error deleting system issue: ' . $e->getMessage());
        }
    }

    /**
     * Search users by ref_id for AJAX requests
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchUsers(Request $request)
    {
        $refId = $request->get('ref_id', '');

        if (strlen($refId) < 2) {
            return response()->json([]);
        }

        $users = User::where('ref_id', 'like', '%' . $refId . '%')
                    ->select('id', 'ref_id', 'fullname')
                    ->limit(10)
                    ->get();

        return response()->json($users);
    }

    /**
     * Search leaders by ref_id for AJAX requests
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchLeaders(Request $request)
    {
        $refId = $request->get('ref_id', '');

        if (strlen($refId) < 2) {
            return response()->json([]);
        }

        $leaders = User::where('ref_id', 'like', '%' . $refId . '%')
                      ->select('id', 'ref_id', 'fullname')
                      ->limit(10)
                      ->get();

        return response()->json($leaders);
    }

    /**
     * Mark issue as solved
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function markAsSolved(Request $request, $id)
    {
        try {
            $solutionDetails = $request->get('solution_details');
            $this->systemIssueRepository->markAsSolved($id, $solutionDetails);

            return redirect()->back()
                           ->with('success', 'Issue marked as solved successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Error marking issue as solved.');
        }
    }

    /**
     * Get statistics for dashboard
     *
     * @return array
     */
    public function getStatistics()
    {
        return [
            'new_issues' => $this->systemIssueRepository->getNewIssuesCount(),
            'solved_issues' => $this->systemIssueRepository->getSolvedIssuesCount(),
            'total_issues' => $this->systemIssueRepository->count()
        ];
    }

    public function breadcrumbs($breadcrumbs = [])
    {
        array_push($this->breadcrumbs, $breadcrumbs);
        return $this->breadcrumbs;
    }

    protected function makeMenu($menuKey)
    {
        // This method should be implemented based on your menu system
        return [];
    }

    /**
     * Handle multiple image uploads with optimization
     *
     * @param array $images
     * @param int $systemIssueId
     * @return void
     */
    private function handleImageUploads($images, $systemIssueId)
    {
        foreach ($images as $image) {
            if ($image->isValid()) {
                $originalName = $image->getClientOriginalName();
                $mimeType = $image->getMimeType();
                $originalFileSize = $image->getSize();

                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

                // Store image in public/uploads/system_issues directory
                $destinationPath = public_path('uploads/system_issues');

                // Create directory if it doesn't exist
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                $image->move($destinationPath, $filename);

                // Create optimized 500x500 thumbnail and remove original
                $this->createOptimizedThumbnail($destinationPath, $filename);

                // Get optimized file size
                $optimizedFileSize = File::size($destinationPath . '/' . $filename);

                // Save image record to database
                SystemIssueImage::create([
                    'system_issue_id' => $systemIssueId,
                    'image_path' => 'uploads/system_issues/' . $filename,
                    'original_name' => $originalName,
                    'mime_type' => $mimeType,
                    'file_size' => $optimizedFileSize
                ]);
            }
        }
    }

    /**
     * Delete an image
     *
     * @param int $imageId
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteImage($imageId)
    {
        try {
            $image = SystemIssueImage::findOrFail($imageId);

            // Delete physical file
            $filePath = public_path($image->image_path);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }

            // Delete database record
            $image->delete();

            return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting image.'], 500);
        }
    }

    /**
     * Delete a recording
     *
     * @param int $recordingId
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteRecording($recordingId)
    {
        try {
            $recording = SystemIssueRecording::findOrFail($recordingId);

            // Delete physical file
            $filePath = public_path($recording->file_path);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }

            // Delete database record
            $recording->delete();

            return response()->json(['success' => true, 'message' => 'Recording deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting recording.'], 500);
        }
    }

    /**
     * Handle multiple recording uploads
     *
     * @param array $recordings
     * @param int $systemIssueId
     * @return void
     */
    private function handleRecordingUploads($recordings, $systemIssueId)
    {
        foreach ($recordings as $recording) {
            if ($recording->isValid()) {
                $originalName = $recording->getClientOriginalName();
                $mimeType = $recording->getMimeType();
                $fileSize = $recording->getSize();

                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $recording->getClientOriginalExtension();

                // Store recording in public/uploads/system_issues/recordings directory
                $destinationPath = public_path('uploads/system_issues/recordings');

                // Create directory if it doesn't exist
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                $recording->move($destinationPath, $filename);

                // Save recording record to database
                SystemIssueRecording::create([
                    'system_issue_id' => $systemIssueId,
                    'filename' => $filename,
                    'original_name' => $originalName,
                    'file_path' => 'uploads/system_issues/recordings/' . $filename,
                    'mime_type' => $mimeType,
                    'file_size' => $fileSize,
                    'duration' => null // Can be calculated later if needed
                ]);
            }
        }
    }

    /**
     * Create optimized 500x500 thumbnail and remove original
     *
     * @param string $destinationPath
     * @param string $filename
     * @return void
     */
    private function createOptimizedThumbnail($destinationPath, $filename)
    {
        try {
            $originalPath = $destinationPath . '/' . $filename;

            // Check if file exists
            if (!File::exists($originalPath)) {
                return;
            }

            // Use DantSu\PHPImageEditor\Image for optimization
             $image = \DantSu\PHPImageEditor\Image::fromPath($originalPath);

            // Resize to 500x500 with crop to maintain aspect ratio
            $image->resize(500, 500, 'outside')
                  ->crop(500, 500, \DantSu\PHPImageEditor\Image::ALIGN_CENTER, \DantSu\PHPImageEditor\Image::ALIGN_MIDDLE);

            // Save as JPG with 80% quality to reduce file size
            $image->saveJPG($originalPath, 80);

        } catch (\Exception $e) {
            // If optimization fails, keep the original file
            \Log::error('Image optimization failed: ' . $e->getMessage());
        }
    }
}