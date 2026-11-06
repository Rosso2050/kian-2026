@extends('layouts.system.master')
@section('title', __('lang.create') . ' ' . __('lang.system_issue'))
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
    </style>
@endsection

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.create') }} {{ __('lang.new') }} {{ __('lang.system_issue') }}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('be.system-issues.index') }}" class="btn btn-warning">
                <i class="fa fa-arrow-left"></i> {{ __('lang.back_to_list') }}
            </a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <form action="{{ route('be.system-issues.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="user_id">{{ __('lang.select_user') }} <span class="text-danger">*</span></label>
                            <select name="user_id" id="user_id" class="form-control select2" required>
                                <option value="">{{ __('lang.search_and_select_user_by_ref_id') }}...</option>
                            </select>
                            @error('user_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                {{ __('lang.start_typing_user_ref_id_to_search') }}
            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="leader_id">{{ __('lang.select_leader') }} <span class="text-danger">*</span></label>
                            <select name="leader_id" id="leader_id" class="form-control select2-leader" required>
                                <option value="">{{ __('lang.search_and_select_leader_by_ref_id') }}...</option>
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
                                    <option value="{{ $team->id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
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
                                <option value="new" {{ old('status') == 'new' ? 'selected' : '' }}>{{ __('lang.new') }}</option>
                                <option value="solved" {{ old('status') == 'solved' ? 'selected' : '' }}>{{ __('lang.solved') }}</option>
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
                              placeholder="{{ __('lang.issue_description') }}..." required>{{ old('description') }}</textarea>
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
                        <option value="عقود" {{ old('issue_reason') == 'عقود' ? 'selected' : '' }}>{{ __('lang.issue_reason_contracts') }}</option>
                        <option value="كورس" {{ old('issue_reason') == 'كورس' ? 'selected' : '' }}>{{ __('lang.issue_reason_course') }}</option>
                        <option value="منتجات" {{ old('issue_reason') == 'منتجات' ? 'selected' : '' }}>{{ __('lang.issue_reason_products') }}</option>
                        <option value="شحن" {{ old('issue_reason') == 'شحن' ? 'selected' : '' }}>{{ __('lang.issue_reason_shipping') }}</option>
                        <option value="الكوتش" {{ old('issue_reason') == 'الكوتش' ? 'selected' : '' }}>{{ __('lang.issue_reason_coach') }}</option>
                        <option value="العمولات" {{ old('issue_reason') == 'العمولات' ? 'selected' : '' }}>{{ __('lang.issue_reason_commissions') }}</option>
                        <option value="مش عاوز يكمل شغل" {{ old('issue_reason') == 'مش عاوز يكمل شغل' ? 'selected' : '' }}>{{ __('lang.issue_reason_not_continue_work') }}</option>
                        <option value="أخرى" {{ old('issue_reason') == 'أخرى' ? 'selected' : '' }}>{{ __('lang.issue_reason_other') }}</option>
                    </select>
                    @error('issue_reason')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.optional') }} - اختر سبب المشكلة إن أمكن
                    </small>
                </div>

                <div class="form-group">
                    <label for="solution_details">{{ __('lang.solution_details') }}</label>
                    <textarea name="solution_details" id="solution_details" class="form-control" rows="4"
                              placeholder="{{ __('lang.solution_details') }}...">{{ old('solution_details') }}</textarea>
                    @error('solution_details')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.optional') }} - {{ __('lang.fill_if_issue_already_solved') }}
                    </small>
                </div>

                <div class="form-group">
                    <label for="images">{{ __('lang.upload_images') }} ({{ __('lang.optional') }})</label>
                    <input type="file" name="images[]" id="images" class="form-control" multiple accept="image/*">
                    @error('images.*')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.max_file_size') }}. {{ __('lang.allowed_formats') }}
                    </small>
                    <div id="image-preview" class="mt-2"></div>
                </div>

                <div class="form-group">
                    <label for="recordings">{{ __('lang.upload_voice_recordings') }} ({{ __('lang.optional') }})</label>
                    <input type="file" name="recordings[]" id="recordings" class="form-control" multiple accept="audio/*,.mp3,.wav,.ogg,.m4a,.aac">
                    @error('recordings.*')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">
                        {{ __('lang.max_file_size_50mb_per_file') }}. {{ __('lang.allowed_formats_audio') }}
                    </small>
                    <div id="recording-preview" class="mt-2"></div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-save"></i> {{ __('lang.create') }} {{ __('lang.system_issue') }}
                    </button>
                    <a href="{{ route('be.system-issues.index') }}" class="btn btn-warning">
                        <i class="fa fa-times"></i> {{ __('lang.cancel') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    console.log('Document ready, initializing Select2...');
    console.log('jQuery version:', $.fn.jquery);
    console.log('Select2 available:', typeof $.fn.select2);
    console.log('User select element found:', $('#user_id').length);
    console.log('Leader select element found:', $('.select2-leader').length);

    // Initialize Select2 for user selection
    $('#user_id').select2({
        placeholder: 'Search and select user by Ref ID...',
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
                console.log('User search response:', data);
                return {
                    results: data.map(function(user) {
                        return {
                            id: user.id,
                            text: user.ref_id + ' - ' + user.fullname
                        };
                    })
                };
            },
            error: function(xhr, status, error) {
                console.error('User search AJAX error:', error, xhr.responseText);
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
        placeholder: 'Search and select leader by Ref ID...',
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
                console.log('Leader search response:', data);
                return {
                    results: data.map(function(user) {
                        return {
                            id: user.id,
                            text: user.ref_id + ' - ' + user.fullname
                        };
                    })
                };
            },
            error: function(xhr, status, error) {
                console.error('Leader search AJAX error:', error, xhr.responseText);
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

    // Auto-populate solution details field based on status
    $('#status').change(function() {
        if ($(this).val() === 'solved') {
            $('#solution_details').attr('placeholder', 'Please describe how this issue was solved...');
            $('#solution_details').focus();
        } else {
            $('#solution_details').attr('placeholder', 'If the issue is already solved, describe the solution here...');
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
            alert('{{ __('lang.description_min_10_chars') }}');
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

    // Image preview functionality
    $('#images').change(function() {
        var preview = $('#image-preview');
        preview.empty();

        if (this.files && this.files.length > 0) {
            $.each(this.files, function(index, file) {
                if (file.type.match('image.*')) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var img = $('<div class="d-inline-block mr-2 mb-2 position-relative">' +
                                   '<img src="' + e.target.result + '" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">' +
                                   '<button type="button" class="btn btn-danger btn-sm position-absolute" style="top: -5px; right: -5px; width: 20px; height: 20px; padding: 0; border-radius: 50%;" onclick="removePreviewImage(this)">' +
                                   '<i class="fa fa-times" style="font-size: 10px;"></i>' +
                                   '</button>' +
                                   '</div>');
                        preview.append(img);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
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

});

// Function to remove preview image
function removePreviewImage(button) {
    $(button).parent().remove();
    // Reset file input if no images left
    if ($('#image-preview').children().length === 0) {
        $('#images').val('');
    }
}
</script>
@endsection
