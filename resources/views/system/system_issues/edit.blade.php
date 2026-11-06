@extends('layouts.system.master')
@section('title', __('lang.edit') . ' ' . __('lang.system_issue'))
@section('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px;
            line-height: 36px;
        }
        .select2-container {
            width: 100% !important;
        }
        .issue-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
@endsection

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.edit') }} {{ __('lang.system_issue') }} #{{ $systemIssue->id }}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('be.system-issues.show', $systemIssue->id) }}" class="btn btn-info">
                <i class="fa fa-eye"></i> {{ __('lang.view') }} {{ __('lang.issue_details') }}
            </a>
            <a href="{{ route('be.system-issues.index') }}" class="btn btn-warning">
                <i class="fa fa-arrow-left"></i> {{ __('lang.back') }} {{ __('lang.To') }} {{ __('lang.List') }}
            </a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <div class="issue-info">
                <div class="row">
                    <div class="col-md-3">
                        <strong>{{ __('lang.issue_id') }}:</strong> #{{ $systemIssue->id }}
                    </div>
                    <div class="col-md-3">
                        <strong>{{ __('lang.current_status') }}:</strong>
                        <span class="badge badge-{{ $systemIssue->status === 'solved' ? 'success' : 'warning' }}">
                            {{ ucfirst($systemIssue->status) }}
                        </span>
                    </div>
                    <div class="col-md-3">
                        <strong>{{ __('lang.created') }}:</strong> {{ $systemIssue->created_at->format('Y-m-d H:i') }}
                    </div>
                    <div class="col-md-3">
                        <strong>{{ __('lang.last_updated') }}:</strong> {{ $systemIssue->updated_at->format('M j, Y \a\t g:i A') }}
                    </div>
                </div>
            </div>

            <form action="{{ route('be.system-issues.update', $systemIssue->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="user_id">{{ __('lang.select_user') }} <span class="text-danger">*</span></label>
                            <select name="user_id" id="user_id" class="form-control select2" required>
                                <option value="">{{ __('lang.search_and_select_user_by_ref_id') }}...</option>
                                @if($systemIssue->user)
                                    <option value="{{ $systemIssue->user->id }}" selected>
                                        {{ $systemIssue->user->ref_id }} - {{ $systemIssue->user->fullname }}
                                    </option>
                                @endif
                            </select>
                            @error('user_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                {{ __('lang.start_typing_user_ref_id_to_search') }}
                            </small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="leader_id">{{ __('lang.select_leader') }} <span class="text-danger">*</span></label>
                            <select name="leader_id" id="leader_id" class="form-control select2-leader" required>
                                <option value="">{{ __('lang.search_and_select_leader_by_ref_id') }}...</option>
                                @if($systemIssue->leader)
                                    <option value="{{ $systemIssue->leader->id }}" selected>
                                        {{ $systemIssue->leader->ref_id }} - {{ $systemIssue->leader->fullname }}
                                    </option>
                                @endif
                            </select>
                            @error('leader_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                {{ __('lang.start_typing_leader_ref_id_to_search') }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="team_id">{{ __('lang.team') }} ({{ __('lang.optional') }})</label>
                            <select name="team_id" id="team_id" class="form-control">
                                <option value="">{{ __('lang.select_team') }}...</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}"
                                        {{ (old('team_id', $systemIssue->team ? $systemIssue->team->id : '') == $team->id) ? 'selected' : '' }}>
                                        {{ $team->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('team_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                {{ __('lang.select_team_associated_with_issue') }}
                            </small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">{{ __('lang.status') }} <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="new" {{ (old('status', $systemIssue->status) == 'new') ? 'selected' : '' }}>{{ __('lang.new') }}</option>
                                <option value="solved" {{ (old('status', $systemIssue->status) == 'solved') ? 'selected' : '' }}>{{ __('lang.solved') }}</option>
                            </select>
                            @error('status')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">{{ __('lang.issue_description') }} <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" class="form-control" rows="5"
                              placeholder="{{ __('lang.issue_description') }}..." required>{{ old('description', $systemIssue->description) }}</textarea>
                    @error('description')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.minimum_10_characters_required') }}
                    </small>
                </div>

                <div class="form-group">
                    <label for="issue_reason">{{ __('lang.issue_reason') }}</label>
                    <select name="issue_reason" id="issue_reason" class="form-control">
                        <option value="">{{ __('lang.choose_issue_reason') }}...</option>
                        <option value="عقود" {{ (old('issue_reason', $systemIssue->issue_reason) == 'عقود') ? 'selected' : '' }}>{{ __('lang.issue_reason_contracts') }}</option>
                        <option value="كورس" {{ (old('issue_reason', $systemIssue->issue_reason) == 'كورس') ? 'selected' : '' }}>{{ __('lang.issue_reason_course') }}</option>
                        <option value="منتجات" {{ (old('issue_reason', $systemIssue->issue_reason) == 'منتجات') ? 'selected' : '' }}>{{ __('lang.issue_reason_products') }}</option>
                        <option value="شحن" {{ (old('issue_reason', $systemIssue->issue_reason) == 'شحن') ? 'selected' : '' }}>{{ __('lang.issue_reason_shipping') }}</option>
                        <option value="الكوتش" {{ (old('issue_reason', $systemIssue->issue_reason) == 'الكوتش') ? 'selected' : '' }}>{{ __('lang.issue_reason_coach') }}</option>
                        <option value="العمولات" {{ (old('issue_reason', $systemIssue->issue_reason) == 'العمولات') ? 'selected' : '' }}>{{ __('lang.issue_reason_commissions') }}</option>
                        <option value="مش عاوز يكمل شغل" {{ (old('issue_reason', $systemIssue->issue_reason) == 'مش عاوز يكمل شغل') ? 'selected' : '' }}>{{ __('lang.issue_reason_not_continue_work') }}</option>
                        <option value="أخرى" {{ (old('issue_reason', $systemIssue->issue_reason) == 'أخرى') ? 'selected' : '' }}>{{ __('lang.issue_reason_other') }}</option>
                    </select>
                    @error('issue_reason')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="solution_details">{{ __('lang.solution_details') }}</label>
                    <textarea name="solution_details" id="solution_details" class="form-control" rows="4"
                              placeholder="{{ __('lang.solution_details') }}...">{{ old('solution_details', $systemIssue->solution_details) }}</textarea>
                    @error('solution_details')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.optional') }} - {{ __('lang.fill_if_issue_already_solved') }}
                    </small>
                </div>

                <!-- Existing Images -->
                @if($systemIssue->images && $systemIssue->images->count() > 0)
                <div class="form-group">
                    <label><strong>{{ __('lang.attached_images') }}:</strong></label>
                    <div class="row" id="existing-images">
                        @foreach($systemIssue->images as $image)
                        <div class="col-md-3 mb-3" id="existing-image-{{ $image->id }}">
                            <div class="card">
                                <img src="{{ asset($image->image_path) }}" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Issue Image">
                                <div class="card-body p-2">
                                    <small class="text-muted">{{ $image->original_name }}</small>
                                    <button type="button" class="btn btn-sm btn-danger btn-block mt-1" onclick="deleteExistingImage({{ $image->id }})">
                        <i class="fa fa-trash"></i> {{ __('lang.remove') }}
                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Existing Recordings -->
                @if($systemIssue->recordings && $systemIssue->recordings->count() > 0)
                <div class="form-group">
                    <label><strong>{{ __('lang.attached_recordings') }}:</strong></label>
                    <div class="row" id="existing-recordings">
                        @foreach($systemIssue->recordings as $recording)
                        <div class="col-md-4 mb-3" id="existing-recording-{{ $recording->id }}">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $recording->filename }}</h6>
                                    <audio controls class="w-100 mb-2">
                                        <source src="{{ $recording->url }}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                    <small class="text-muted d-block">{{ $recording->formatted_size }} - {{ $recording->formatted_duration }}</small>
                                    <button type="button" class="btn btn-sm btn-danger btn-block mt-2" onclick="deleteExistingRecording({{ $recording->id }})">
                                        <i class="fa fa-trash"></i> {{ __('lang.remove') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Voice Recording Upload -->
                <div class="form-group">
                    <label for="recordings">{{ __('lang.upload_voice_recordings') }} ({{ __('lang.optional') }})</label>
                    <input type="file" name="recordings[]" id="recordings" class="form-control-file" multiple accept="audio/mpeg,audio/wav,audio/ogg,audio/mp3,audio/m4a">
                    @error('recordings')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    @error('recordings.*')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.max_file_size_10mb_per_file') }}. {{ __('lang.allowed_formats_audio') }}.
                    </small>
                    <div id="recording-preview" class="mt-3"></div>
                </div>

                <!-- Image Upload -->
                <div class="form-group">
                    <label for="images">{{ __('lang.upload_images') }} ({{ __('lang.optional') }})</label>
                    <input type="file" name="images[]" id="images" class="form-control-file" multiple accept="image/jpeg,image/png,image/jpg,image/gif">
                    @error('images')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.max_file_size') }}. {{ __('lang.allowed_formats') }}.
                    </small>
                    <div id="image-preview" class="row mt-3"></div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save"></i> {{ __('lang.update') }} {{ __('lang.system_issue') }}
                    </button>
                    @if($systemIssue->status === 'new')
                        <button type="button" class="btn btn-primary" id="markAsSolvedBtn">
                        <i class="fa fa-check"></i> {{ __('lang.mark_as_solved') }}
                    </button>
                    @endif
                    <a href="{{ route('be.system-issues.show', $systemIssue->id) }}" class="btn btn-info">
                        <i class="fa fa-eye"></i> {{ __('lang.view_details') }}
                    </a>
                    <a href="{{ route('be.system-issues.index') }}" class="btn btn-warning">
                        <i class="fa fa-times"></i> {{ __('lang.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Mark as Solved Modal -->
    <div class="modal fade" id="markSolvedModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('lang.mark_issue_as_solved') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="markSolvedForm" action="{{ route('be.system-issues.mark-solved', $systemIssue->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="modal_solution_details">{{ __('lang.solution_details') }} <span class="text-danger">*</span></label>
                            <textarea name="solution_details" id="modal_solution_details" class="form-control" rows="4"
                                      placeholder="{{ __('lang.please_describe_how_issue_was_solved') }}..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" data-dismiss="modal">{{ __('lang.cancel') }}</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-check"></i> {{ __('lang.mark_as_solved') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 for user selection
    $('#user_id').select2({
        placeholder: '{{ __('lang.search_and_select_user_by_ref_id') }}...',
        allowClear: true,
        ajax: {
            url: '{{ route("be.system-issues.search-users") }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    ref_id: params.term // search term
                };
            },
            processResults: function (data) {
                return {
                    results: data.map(function(user) {
                        return {
                            id: user.id,
                            text: user.ref_id + ' - ' + user.name
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 2,
        templateResult: function(user) {
            if (user.loading) {
                return user.text;
            }

            var parts = user.text.split(' - ');
            if (parts.length === 2) {
                return $('<span><strong>' + parts[0] + '</strong> - ' + parts[1] + '</span>');
            }
            return user.text;
        },
        templateSelection: function(user) {
            return user.text || user.id;
        }
    });

    // Initialize Select2 for leader selection
    $('.select2-leader').select2({
        placeholder: '{{ __('lang.search_and_select_leader_by_ref_id') }}...',
        allowClear: true,
        ajax: {
            url: '{{ route("be.system-issues.search-leaders") }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    ref_id: params.term // search term
                };
            },
            processResults: function (data) {
                return {
                    results: data.map(function(leader) {
                        return {
                            id: leader.id,
                            text: leader.ref_id + ' - ' + leader.name
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 2,
        templateResult: function(leader) {
            if (leader.loading) {
                return leader.text;
            }

            var parts = leader.text.split(' - ');
            if (parts.length === 2) {
                return $('<span><strong>' + parts[0] + '</strong> - ' + parts[1] + '</span>');
            }
            return leader.text;
        },
        templateSelection: function(leader) {
            return leader.text || leader.id;
        }
    });

    // Auto-populate solution details field based on status
    $('#status').change(function() {
        if ($(this).val() === 'solved') {
            $('#solution_details').attr('placeholder', '{{ __('lang.please_describe_how_issue_was_solved') }}...');
            $('#solution_details').focus();
        } else {
            $('#solution_details').attr('placeholder', '{{ __('lang.if_issue_already_solved_describe_solution') }}...');
        }
    });

    // Mark as Solved button
    $('#markAsSolvedBtn').click(function() {
        var existingSolutionDetails = $('#solution_details').val().trim();

        if (existingSolutionDetails && existingSolutionDetails.length > 0) {
            // If solution details already exist, submit directly without showing modal
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("be.system-issues.mark-solved", $systemIssue->id) }}';

            // Add CSRF token
            var csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            // Add solution details
            var solutionInput = document.createElement('input');
            solutionInput.type = 'hidden';
            solutionInput.name = 'solution_details';
            solutionInput.value = existingSolutionDetails;
            form.appendChild(solutionInput);

            document.body.appendChild(form);
            form.submit();
        } else {
            // If no solution details exist, show modal to get them
            $('#modal_solution_details').val('');
            $('#markSolvedModal').modal('show');
        }
    });

    // Form validation
    $('form').submit(function(e) {
        var userId = $('#user_id').val();
        var leaderId = $('#leader_id').val();
        var description = $('#description').val().trim();
        var status = $('#status').val();

        if (!userId) {
            alert('{{ __('lang.please_select_user') }}');
            e.preventDefault();
            return false;
        }

        if (!leaderId) {
            alert('{{ __('lang.please_select_leader') }}');
            e.preventDefault();
            return false;
        }

        if (description.length < 10) {
            alert('{{ __('lang.description_must_be_at_least_10_characters') }}');
            e.preventDefault();
            return false;
        }

        if (status === 'solved') {
            var solutionDetails = $('#solution_details').val().trim();
            if (!solutionDetails) {
                var confirm = window.confirm('{{ __('lang.marked_solved_no_solution_details_continue') }}');
                if (!confirm) {
                    e.preventDefault();
                    return false;
                }
            }
        }

        return true;
    });

    // Mark as solved form validation
    $('#markSolvedForm').submit(function(e) {
        var solutionDetails = $('#modal_solution_details').val().trim();
        if (!solutionDetails) {
            alert('{{ __('lang.please_provide_solution_details_before_marking_solved') }}');
            e.preventDefault();
            return false;
        }
        return true;
    });

    // Recording preview functionality
    $('#recordings').change(function() {
        var preview = $('#recording-preview');
        preview.empty();

        if (this.files && this.files.length > 0) {
            $.each(this.files, function(index, file) {
                if (file.type.match('audio.*')) {
                    var audioUrl = URL.createObjectURL(file);
                    var audioElement = $('<div class="mb-2">' +
                                       '<small class="text-muted d-block">' + file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)</small>' +
                                       '<audio controls class="d-block mt-1" style="width: 300px;">' +
                                       '<source src="' + audioUrl + '" type="' + file.type + '">' +
                                       'Your browser does not support the audio element.' +
                                       '</audio>' +
                                       '</div>');
                    preview.append(audioElement);
                }
            });
        }
    });

    // Image preview functionality
    $('#images').change(function() {
        var preview = $('#image-preview');
        preview.empty();

        if (this.files) {
            $.each(this.files, function(index, file) {
                if (file.type.match('image.*')) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var imageHtml = '<div class="col-md-3 mb-3 preview-image" data-index="' + index + '">' +
                            '<div class="card">' +
                                '<img src="' + e.target.result + '" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Preview">' +
                                '<div class="card-body p-2">' +
                                    '<small class="text-muted">' + file.name + '</small>' +
                                    '<button type="button" class="btn btn-sm btn-danger btn-block mt-1" onclick="removePreviewImage(' + index + ')">' +
                                        '<i class="fa fa-times"></i> {{ __('lang.remove') }}' +
                                    '</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>';
                        preview.append(imageHtml);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
});

// Remove preview image function
function removePreviewImage(index) {
    $('.preview-image[data-index="' + index + '"]').remove();

    // Reset file input to remove the file
    var input = document.getElementById('images');
    var dt = new DataTransfer();
    var files = input.files;

    for (var i = 0; i < files.length; i++) {
        if (i !== index) {
            dt.items.add(files[i]);
        }
    }

    input.files = dt.files;

    // Refresh preview
    $('#images').trigger('change');
}

// Delete existing recording function
function deleteExistingRecording(recordingId) {
    if (confirm('{{ __('lang.confirm_remove_recording') }}')) {
        $.ajax({
            url: '{{ route("be.system-issues.delete-recording", ":id") }}'.replace(':id', recordingId),
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#existing-recording-' + recordingId).fadeOut(300, function() {
                        $(this).remove();

                        // Hide the entire existing recordings section if no recordings left
                        if ($('#existing-recordings .col-md-4').length === 0) {
                            $('#existing-recordings').closest('.form-group').hide();
                        }
                    });
                } else {
                    alert('{{ __('lang.error_removing_recording') }}: ' + (response.message || '{{ __('lang.unknown_error') }}'));
                }
            },
            error: function() {
                alert('{{ __('lang.error_removing_recording') }}. {{ __('lang.please_try_again') }}');
            }
        });
    }
}

// Delete existing image function
function deleteExistingImage(imageId) {
    if (confirm('{{ __('lang.confirm_remove_image') }}')) {
        $.ajax({
            url: '{{ route("be.system-issues.delete-image", ":id") }}'.replace(':id', imageId),
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    $('#existing-image-' + imageId).fadeOut(300, function() {
                        $(this).remove();

                        // Hide the entire existing images section if no images left
                        if ($('#existing-images .col-md-3').length === 0) {
                            $('#existing-images').closest('.form-group').hide();
                        }
                    });
                } else {
                    alert('{{ __('lang.error_removing_image') }}: ' + (response.message || 'Unknown error'));
                }
            },
            error: function() {
                alert('{{ __('lang.error_removing_image') }}. Please try again.');
            }
        });
    }
}
</script>
@endsection
