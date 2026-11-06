@extends('layouts.site.master')
@section('title', 'Voice Recording')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Voice Recording</div>
                <div class="card-body">
                    <div class="alert alert-info">
                         برجاء اتمام التسجيل الصوتى فى مدة لا تقل عن دقيقة، يجب مراعاة ان يكون الصوت واضح ومسموع وبعيد عن أى ضوضاء
                    </div>

                    @if($recording)
                        <div class="mb-4 text-center">
                            <h5>Your Current Recording</h5>
                            <audio controls src="{{ asset('uploads/voice_recordings/' . $recording->file_path) }}" class="w-100 mt-2"></audio>
                            <p class="mt-1 text-muted">Duration: {{ $recording->duration }} seconds</p>

                            @if($canDelete)
                                <form action="{{ route('site.voice.delete') }}" method="POST" class="mt-2" onsubmit="return confirm('Are you sure you want to delete this recording?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete & Re-record</button>
                                </form>
                            @else
                                <div class="alert alert-warning mt-2">
                                    You cannot change this recording because your account is active.
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center">
                            <div id="recording-controls" class="mb-3">
                                <button id="startRecord" class="btn btn-primary btn-lg"><i class="fa fa-microphone"></i> Start Recording</button>
                                <button id="stopRecord" class="btn btn-danger btn-lg" style="display:none;"><i class="fa fa-stop"></i> Stop Recording</button>
                            </div>

                            <div id="timer" class="mb-3" style="font-size: 1.5rem; display:none;">00:00</div>

                            <audio id="audioPreview" controls style="display:none;" class="w-100 mb-3"></audio>

                            <div id="uploadControls" style="display:none;">
                                <button id="uploadRecord" class="btn btn-success btn-lg"><i class="fa fa-upload"></i> Save Recording</button>
                                <button id="cancelRecord" class="btn btn-secondary btn-lg">Cancel</button>
                            </div>

                            <div id="statusMessage" class="mt-2"></div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let mediaRecorder;
        let audioChunks = [];
        let startTime;
        let timerInterval;
        let audioBlob;
        let duration = 0;

        const startBtn = document.getElementById('startRecord');
        const stopBtn = document.getElementById('stopRecord');
        const uploadBtn = document.getElementById('uploadRecord');
        const cancelBtn = document.getElementById('cancelRecord');
        const timerDisplay = document.getElementById('timer');
        const audioPreview = document.getElementById('audioPreview');
        const statusMsg = document.getElementById('statusMessage');

        // Check for MediaRecorder support
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            alert('Your browser does not support audio recording. Please use a modern browser like Chrome, Firefox, or Edge.');
            if(statusMsg) statusMsg.textContent = 'Audio recording not supported on this browser.';
            if(startBtn) startBtn.disabled = true;
            return;
        }

        if (startBtn) {
            startBtn.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });

                    // Try to find a supported mime type
                    let options = { mimeType: 'audio/webm' };
                    if (!MediaRecorder.isTypeSupported('audio/webm')) {
                         if (MediaRecorder.isTypeSupported('audio/mp4')) {
                             options = { mimeType: 'audio/mp4' };
                         } else if (MediaRecorder.isTypeSupported('audio/ogg')) {
                             options = { mimeType: 'audio/ogg' };
                         } else {
                             // Let the browser choose default
                             options = undefined;
                         }
                    }

                    mediaRecorder = new MediaRecorder(stream, options);
                    audioChunks = [];

                    mediaRecorder.ondataavailable = event => {
                        if (event.data.size > 0) {
                            audioChunks.push(event.data);
                        }
                    };

                    mediaRecorder.onstop = () => {
                        // Create blob with the same type as recorder
                        const blobType = mediaRecorder.mimeType || 'audio/webm';
                        audioBlob = new Blob(audioChunks, { type: blobType });

                        const audioUrl = URL.createObjectURL(audioBlob);
                        audioPreview.src = audioUrl;
                        audioPreview.style.display = 'block';

                        // Calculate duration
                        duration = Math.floor((Date.now() - startTime) / 1000);

                        document.getElementById('recording-controls').style.display = 'none';
                        document.getElementById('uploadControls').style.display = 'block';

                        // Stop all tracks to release microphone
                        stream.getTracks().forEach(track => track.stop());
                    };

                    mediaRecorder.start();
                    startTime = Date.now();

                    startBtn.style.display = 'none';
                    stopBtn.style.display = 'inline-block';
                    timerDisplay.style.display = 'block';
                    statusMsg.textContent = 'Recording...';

                    timerInterval = setInterval(() => {
                        const elapsed = Math.floor((Date.now() - startTime) / 1000);
                        const minutes = Math.floor(elapsed / 60).toString().padStart(2, '0');
                        const seconds = (elapsed % 60).toString().padStart(2, '0');
                        timerDisplay.textContent = `${minutes}:${seconds}`;
                    }, 1000);

                } catch (err) {
                    console.error('Error accessing microphone:', err);
                    if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                        alert('Permission to access microphone was denied. Please allow microphone access to record voice.');
                    } else {
                        alert('Could not access microphone: ' + err.message);
                    }
                }
            });

            stopBtn.addEventListener('click', () => {
                if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                    mediaRecorder.stop();
                    clearInterval(timerInterval);
                    stopBtn.style.display = 'none';
                    statusMsg.textContent = 'Recording stopped. Please review and save.';
                }
            });

            cancelBtn.addEventListener('click', () => {
                audioPreview.style.display = 'none';
                audioPreview.src = '';
                document.getElementById('uploadControls').style.display = 'none';
                document.getElementById('recording-controls').style.display = 'block';
                startBtn.style.display = 'inline-block';
                timerDisplay.style.display = 'none';
                timerDisplay.textContent = '00:00';
                statusMsg.textContent = '';
                audioBlob = null;
                audioChunks = [];
            });

            uploadBtn.addEventListener('click', () => {
                if (duration < 60) {
                    alert('Recording must be at least 60 seconds long. Current duration: ' + duration + 's');
                    return;
                }

                if (!audioBlob) {
                    alert('No recording found.');
                    return;
                }

                // Function to convert ArrayBuffer to base64
                function arrayBufferToBase64(buffer) {
                    let binary = '';
                    const bytes = new Uint8Array(buffer);
                    const len = bytes.byteLength;
                    for (let i = 0; i < len; i++) {
                        binary += String.fromCharCode(bytes[i]);
                    }
                    return window.btoa(binary);
                }

                const reader = new FileReader();
                reader.readAsArrayBuffer(audioBlob);
                reader.onloadend = () => {
                    const arrayBuffer = reader.result;
                    const base64String = arrayBufferToBase64(arrayBuffer);
                    const base64data = 'data:' + (mediaRecorder.mimeType || 'audio/webm') + ';base64,' + base64String;

                    statusMsg.textContent = 'Uploading...';
                    uploadBtn.disabled = true;

                    fetch('{{ route("site.voice.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            audio_data: base64data,
                            duration: duration
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.message);
                            uploadBtn.disabled = false;
                            statusMsg.textContent = 'Error uploading: ' + data.message;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred during upload.');
                        uploadBtn.disabled = false;
                        statusMsg.textContent = 'Error uploading.';
                    });
                };
            });
        }
    });
</script>
@endsection
