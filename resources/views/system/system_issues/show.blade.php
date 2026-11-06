@extends('layouts.system.master')
@section('title', __('lang.issue_details'))
@section('styles')
    <style>
        .issue-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .info-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .status-badge {
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 20px;
        }
        .timeline-item {
            border-left: 3px solid #007bff;
            padding-left: 20px;
            margin-bottom: 20px;
            position: relative;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #007bff;
        }
        .user-info {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 0 8px 8px 0;
        }
        .description-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
        }
        .solution-box {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 20px;
        }
        .leader-info {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 0 8px 8px 0;
        }
        .recording-item {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
        }
        .audio-player {
            width: 100%;
            margin-top: 10px;
        }
    </style>
@endsection

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.issue_details') }}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('be.system-issues.edit', $systemIssue->id) }}" class="btn btn-warning">
                <i class="fa fa-edit"></i> {{ __('lang.edit') }} {{ __('lang.system_issue') }}
            </a>
            @if($systemIssue->status === 'new')
                <button type="button" class="btn btn-success" onclick="markAsSolved()">
                    <i class="fa fa-check"></i> {{ __('lang.mark_as_solved') }}
                </button>
            @endif
            <button type="button" class="btn btn-danger" onclick="deleteIssue()">
                <i class="fa fa-trash"></i> {{ __('lang.delete') }}
            </button>
            <a href="{{ route('be.system-issues.index') }}" class="btn btn-warning">
                <i class="fa fa-arrow-left"></i> {{ __('lang.back') }} {{ __('lang.To') }} {{ __('lang.List') }}
            </a>
        </div>
    </div>

    @include('layouts.system.alert')

    <!-- Issue Header -->
    <div class="issue-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="mb-0">
                    <i class="fa fa-bug"></i> {{ __('lang.system_issue') }} #{{ $systemIssue->id }}
                </h3>
                <p class="mb-0 mt-2 opacity-75">
                    {{ __('lang.created_by') }} {{ $systemIssue->created_at->format('F j, Y \a\t g:i A') }}
                </p>
            </div>
            <div class="col-md-4 text-right">
                <span class="status-badge badge-{{ $systemIssue->status === 'solved' ? 'success' : 'warning' }}">
                    <i class="fa fa-{{ $systemIssue->status === 'solved' ? 'check-circle' : 'clock' }}"></i>
                    {{ ucfirst($systemIssue->status) }}
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-md-8">
            <!-- Issue Description -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-file-text"></i> {{ __('lang.issue_description') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="description-box">
                        <p class="mb-0">{{ $systemIssue->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Issue Reason -->
            @if($systemIssue->issue_reason)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fa fa-tag"></i> سبب المشكلة
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="info-card">
                            <span class="badge badge-primary" style="font-size: 14px; padding: 8px 16px;">{{ $systemIssue->issue_reason }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Solution Details -->
            @if($systemIssue->solution_details)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fa fa-lightbulb"></i> {{ __('lang.solution_details') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="solution-box">
                            <p class="mb-0">{{ $systemIssue->solution_details }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Issue Images -->
            @if($systemIssue->images && $systemIssue->images->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fa fa-images"></i> {{ __('lang.attached_images') }} ({{ $systemIssue->images->count() }})
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($systemIssue->images as $image)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="card border">
                                        <img src="{{ asset( $image->image_path) }}"
                                             class="card-img-top"
                                             style="height: 200px; object-fit: cover; cursor: pointer;"
                                             alt="Issue Image"
                                             onclick="openImageModal('{{ asset( $image->image_path) }}', '{{ $image->original_name }}')">
                                        <div class="card-body p-2">
                                            <small class="text-muted d-block">{{ $image->original_name }}</small>
                                            <small class="text-muted">{{ number_format($image->file_size / 1024, 1) }} KB</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Voice Recordings -->
            @if($systemIssue->recordings && $systemIssue->recordings->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fa fa-microphone"></i> {{ __('lang.voice_recordings') }} ({{ $systemIssue->recordings->count() }})
                        </h5>
                    </div>
                    <div class="card-body">
                        @foreach($systemIssue->recordings as $recording)
                            <div class="recording-item">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">{{ $recording->original_name }}</h6>
                                        <small class="text-muted">
                                            <i class="fa fa-clock"></i> {{ $recording->created_at->format('M j, Y g:i A') }} |
                                            <i class="fa fa-hdd"></i> {{ number_format($recording->file_size / 1024, 1) }} KB
                                        </small>
                                    </div>
                                    <a href="{{ asset($recording->file_path) }}" download="{{ $recording->original_name }}"
                                       class="btn btn-sm btn-outline-primary" title="Download Recording">
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                                <audio controls class="audio-player">
                                    <source src="{{ asset($recording->file_path) }}" type="{{ $recording->mime_type }}">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <!-- User Information -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-user"></i> {{ __('lang.user') }} {{ __('lang.information') }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($systemIssue->user)
                        <div class="user-info">
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.name') }}:</strong><br>
                                    {{ $systemIssue->user->fullname }}
                                </div>
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.reference_id') }}:</strong><br>
                                    <code>{{ $systemIssue->user->ref_id }}</code>
                                </div>
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.mobile') }}:</strong><br>
                                    {{ $systemIssue->user->mobile }}
                                </div>
                                <div class="col-12">
                                    <a href="{{ route('users_admin.show', $systemIssue->user->ref_id) }}" target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fa fa-eye"></i> View User Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            {{ __('lang.user_information_not_available') }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Leader Information -->
            @if($systemIssue->leader)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fa fa-user-tie"></i> {{ __('lang.leader') }} {{ __('lang.information') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="leader-info">
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.name') }}:</strong><br>
                                    {{ $systemIssue->leader->fullname }}
                                </div>
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.reference_id') }}:</strong><br>
                                    <code>{{ $systemIssue->leader->ref_id }}</code>
                                </div>
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.mobile') }}:</strong><br>
                                    {{ $systemIssue->leader->mobile }}
                                </div>
                                <div class="col-12">
                                    <a href="{{ route('users_admin.show', $systemIssue->leader->ref_id) }}" target="_blank" class="btn btn-sm btn-warning">
                                        <i class="fa fa-eye"></i> View Leader Profile
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Team Information -->
            @if($systemIssue->team)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fa fa-users"></i> {{ __('lang.team') }} {{ __('lang.information') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="team-info">
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.team') }} {{ __('lang.name') }}:</strong><br>
                                    {{ $systemIssue->team->title }}
                                </div>
                                <div class="col-12 mb-2">
                                    <strong>{{ __('lang.status') }}:</strong><br>
                                    @if($systemIssue->team->status == 1)
                                        <span class="badge badge-success">{{ __('lang.active') }}</span>
                                    @else
                                        <span class="badge badge-danger">{{ __('lang.inactive') }}</span>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Issue Timeline -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-history"></i> {{ __('lang.issue_timeline') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline-item">
                        <h6 class="mb-1">Issue Created</h6>
                        <small class="text-muted">
                            {{ $systemIssue->created_at->format('M j, Y \a\t g:i A') }}
                        </small>
                        <p class="mb-0 mt-1">{{ __('lang.system_issue') }} {{ __('lang.created') }}</p>
                    </div>

                    @if($systemIssue->updated_at != $systemIssue->created_at)
                        <div class="timeline-item">
                            <h6 class="mb-1">Last Updated</h6>
                            <small class="text-muted">
                                {{ $systemIssue->updated_at->format('M j, Y \a\t g:i A') }}
                            </small>
                            <p class="mb-0 mt-1">Issue details modified</p>
                        </div>
                    @endif

                    @if($systemIssue->status === 'solved')
                        <div class="timeline-item" style="border-left-color: #28a745;">
                            <h6 class="mb-1 text-success">Issue Resolved</h6>
                            <small class="text-muted">
                                {{ $systemIssue->updated_at->format('M j, Y \a\t g:i A') }}
                            </small>
                            <p class="mb-0 mt-1">{{ __('lang.system_issue') }} {{ __('lang.mark_as_solved') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-chart-bar"></i> {{ __('lang.quick_stats') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary">{{ $systemIssue->created_at->diffForHumans() }}</h4>
                            <small class="text-muted">{{ __('lang.age') }}</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-{{ $systemIssue->status === 'solved' ? 'success' : 'warning' }}">
                                {{ $systemIssue->status === 'solved' ? __('lang.solved') : __('lang.pending') }}
                            </h4>
                            <small class="text-muted">{{ __('lang.status') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>





    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalTitle">Image Preview</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" alt="Full Size Image">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                    <a id="downloadImageBtn" href="" download class="btn btn-primary">
                        <i class="fa fa-download"></i> {{ __('lang.download_image') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
// Function to mark issue as solved with native confirmation
function markAsSolved() {
    var solutionDetails = prompt('{{ __('lang.solution_details') }} (required):');
    if (solutionDetails && solutionDetails.trim()) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('be.system-issues.mark-solved', $systemIssue->id) }}';

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'PATCH';
        form.appendChild(methodField);

        var solutionField = document.createElement('input');
        solutionField.type = 'hidden';
        solutionField.name = 'solution_details';
        solutionField.value = solutionDetails.trim();
        form.appendChild(solutionField);

        document.body.appendChild(form);
        form.submit();
    } else if (solutionDetails !== null) {
        alert('{{ __('lang.solution_details') }} required before marking as solved.');
    }
}

// Function to delete issue with native confirmation
function deleteIssue() {
    if (confirm('{{ __('lang.confirm_delete_issue') }}\n\n{{ __('lang.warning_this_action_cannot_be_undone') }}.')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('be.system-issues.destroy', $systemIssue->id) }}';

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);

        document.body.appendChild(form);
        form.submit();
    }
}

// Function to open image modal
function openImageModal(imageSrc, imageName) {
    $('#modalImage').attr('src', imageSrc);
    $('#imageModalTitle').text(imageName || 'Image Preview');
    $('#downloadImageBtn').attr('href', imageSrc);
    $('#downloadImageBtn').attr('download', imageName || 'image');
    $('#imageModal').modal('show');
}
</script>
@endsection
