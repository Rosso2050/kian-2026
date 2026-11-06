<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Entities\UserVoiceRecording;
use Illuminate\Support\Facades\File;

class UserVoiceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recording = $user->voiceRecording;
        $canDelete = false;

        if ($user->primaryNode && $user->primaryNode->active == 0) {
            $canDelete = true;
        }

        return view('site.voice.index', compact('recording', 'canDelete'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'audio_data' => 'required',
            'duration' => 'required|integer|min:60', // Minimum 60 seconds
        ]);

        $user = Auth::user();

        // Check if user can record (e.g. if they already have one and can't delete)
        if ($user->voiceRecording && !($user->primaryNode && $user->primaryNode->active == 0)) {
            return response()->json(['success' => false, 'message' => 'You cannot re-record.'], 403);
        }

        // Handle File Upload
        $audioData = $request->input('audio_data');
        \Log::info('Audio data received: ' . substr($audioData, 0, 100) . '...');
        // Decode base64
        // Expected format: "data:audio/webm;base64,GkXfo59ChoEBQveBAUL..."
        // Also allow video/webm as some browsers record audio in video container
        if (preg_match('/^data:(.+?);base64,/', $audioData, $matches)) {
            $mimeType = trim($matches[1]);
            $audioData = substr($audioData, strpos($audioData, ',') + 1);
            // Determine file extension based on mime type
            $type = 'webm'; // default
            if (strpos($mimeType, 'mp4') !== false) {
                $type = 'mp4';
            } elseif (strpos($mimeType, 'ogg') !== false) {
                $type = 'ogg';
            } elseif (strpos($mimeType, 'wav') !== false) {
                $type = 'wav';
            } elseif (strpos($mimeType, 'webm') !== false) {
                $type = 'webm';
            }
            $audioData = base64_decode($audioData);
            if ($audioData === false) {
                 return response()->json(['success' => false, 'message' => 'Base64 decoding failed'], 400);
            }
        } else {
            $commaPos = strpos($audioData, 'base64,');
            if ($commaPos !== false) {
                $header = substr($audioData, 0, $commaPos);
                $payload = substr($audioData, $commaPos + strlen('base64,'));
                $audioData = base64_decode($payload);
                if ($audioData === false) {
                    return response()->json(['success' => false, 'message' => 'Base64 decoding failed'], 400);
                }
                if (preg_match('/^data:(.+?);/i', $header, $m2)) {
                    $mimeType = trim($m2[1]);
                } else {
                    $mimeType = 'application/octet-stream';
                }
                $type = 'webm';
                if (strpos($mimeType, 'mp4') !== false) {
                    $type = 'mp4';
                } elseif (strpos($mimeType, 'ogg') !== false) {
                    $type = 'ogg';
                } elseif (strpos($mimeType, 'wav') !== false) {
                    $type = 'wav';
                } elseif (strpos($mimeType, 'webm') !== false) {
                    $type = 'webm';
                }
            } else {
                return response()->json(['success' => false, 'message' => 'Invalid audio data format'], 400);
            }
        }

        $fileName = 'voice_' . $user->id . '_' . time() . '.' . $type;
        $path = public_path('uploads/voice_recordings');
        
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        File::put($path . '/' . $fileName, $audioData);

        // Delete old recording if exists
        if ($user->voiceRecording) {
            $oldPath = public_path('uploads/voice_recordings/' . $user->voiceRecording->file_path);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
            $user->voiceRecording->delete();
        }

        // Save to DB
        UserVoiceRecording::create([
            'user_id' => $user->id,
            'file_path' => $fileName,
            'duration' => $request->duration
        ]);

        return response()->json(['success' => true, 'message' => 'Recording saved successfully.']);
    }

    public function delete()
    {
        $user = Auth::user();

        if ($user->primaryNode && $user->primaryNode->active > 0) {
            return back()->with('error', 'You cannot delete this recording.');
        }

        if ($user->voiceRecording) {
            $path = public_path('uploads/voice_recordings/' . $user->voiceRecording->file_path);
            if (File::exists($path)) {
                File::delete($path);
            }
            $user->voiceRecording->delete();
            return back()->with('success', 'Recording deleted successfully.');
        }

        return back()->with('error', 'No recording found.');
    }
}
