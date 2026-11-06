<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Entities\UserVoiceRecording;
use App\Entities\ArchiveUserVoice;
use App\Entities\User;
use Illuminate\Support\Facades\File;

class AdminVoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = UserVoiceRecording::with(['user', 'user.archiveVoice'])
            ->whereHas('user', function ($q) {
                $q->where(function ($qq) {
                    $qq->whereNull('block')->orWhere('block', '!=', 1);
                });
            });

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->whereHas('user', function($q) use ($search) {
                $q->where(function ($qq) {
                    $qq->whereNull('block')->orWhere('block', '!=', 1);
                })->where(function ($qq) use ($search) {
                    $qq->where('fullname', 'like', "%{$search}%")
                      ->orWhere('ref_id', 'like', "%{$search}%")
                      ->orWhere('mobile', 'like', "%{$search}%");
                });
            });
        }

        $recordings = $query->paginate(20);

        return view('system.voice.index', compact('recordings'));
    }

    public function archive(Request $request)
    {
        $queryUsers = ArchiveUserVoice::with('user')
            ->whereHas('user', function ($q) {
                $q->where(function ($qq) {
                    $qq->whereNull('block')->orWhere('block', '!=', 1);
                });
            });

        if ($request->has('search')) {
            $search = $request->get('search');
            $queryUsers->whereHas('user', function($q) use ($search) {
                $q->where(function ($qq) {
                    $qq->whereNull('block')->orWhere('block', '!=', 1);
                })->where(function ($qq) use ($search) {
                    $qq->where('fullname', 'like', "%{$search}%")
                      ->orWhere('ref_id', 'like', "%{$search}%")
                      ->orWhere('mobile', 'like', "%{$search}%");
                });
            });
        }

        $archivedUsers = $queryUsers->paginate(20, ['*'], 'page_users');

        return view('system.voice.archive', compact('archivedUsers'));
    }

    public function missing(Request $request)
    {
        $query = User::whereHas('orderTransactions')
            ->doesntHave('voiceRecording')
            ->doesntHave('archiveVoice')
            ->where(function ($q) {
                $q->whereNull('block')->orWhere('block', '!=', 1);
            })
            ->where('created_at', '>=', '2026-01-06 00:00:00');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('ref_id', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('id', 'desc')->paginate(20);

        return view('system.voice.missing', compact('users'));
    }
    public function old(Request $request)
    {
        $query = User::doesntHave('voiceRecording')
            ->doesntHave('archiveVoice')
            ->where(function ($q) {
                $q->whereNull('block')->orWhere('block', '!=', 1);
            })
            ->where('created_at', '<', '2026-01-06 00:00:00');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('ref_id', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('id', 'desc')->paginate(20);

        return view('system.voice.old', compact('users'));
    }

    public function upload(Request $request, $userId)
    {
        $request->validate([
            'recording' => 'required|file|max:10240',
        ]);

        $user = User::findOrFail($userId);

        $file = $request->file('recording');
        $extension = $file->getClientOriginalExtension();
        $fileName = 'voice_' . $user->id . '_' . time() . '.' . $extension;
        $path = public_path('uploads/voice_recordings');

        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $file->move($path, $fileName);

        if ($user->voiceRecording) {
            $oldPath = public_path('uploads/voice_recordings/' . $user->voiceRecording->file_path);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
            $user->voiceRecording->delete();
        }

        // Also remove from archive if they were there
        if ($user->archiveVoice) {
            $user->archiveVoice->delete();
        }

        UserVoiceRecording::create([
            'user_id' => $user->id,
            'file_path' => $fileName,
            'duration' => null,
            'is_visible' => 0
        ]);

        // Send SMS
        $message = 'تم توثيق حسابك فى شركة كيان بواسطة مكالمة هاتفية';
        try {
            send_sms(1, [$user->mobile], $message);
        } catch (\Exception $e) {
            // Log error but don't fail the request
        }

        return back()->with('flash_message', 'Recording uploaded successfully.');
    }

    public function toggleVisibility($id)
    {
        $recording = UserVoiceRecording::findOrFail($id);
        $recording->is_visible = !$recording->is_visible;
        $recording->save();

        return back()->with('flash_message', 'Visibility updated successfully.');
    }

    public function destroy($id)
    {
        $recording = UserVoiceRecording::findOrFail($id);

        // Delete file
        $path = public_path('uploads/voice_recordings/' . $recording->file_path);
        if (File::exists($path)) {
            File::delete($path);
        }

        $recording->delete();

        return back()->with('flash_message', 'Recording deleted successfully.');
    }

    public function addToArchive(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        if (!$user->archiveVoice) {
            ArchiveUserVoice::create([
                'user_id' => $user->id,
                'created_by' => auth()->id()
            ]);
        }

        return back()->with('flash_message', 'User archived successfully.');
    }

    public function removeFromArchive(Request $request, $userId)
    {
        $archive = ArchiveUserVoice::where('user_id', $userId)->first();
        if ($archive) {
            $archive->delete();
        }
        return back()->with('flash_message', 'User removed from archive successfully.');
    }
}
