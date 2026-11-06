@extends('layouts.site.master')
@section('title', __('lang.new_support_request'))

@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css') }}" rel="stylesheet"/>
    @include('site.support.partials.styles')
@endsection

@section('content')
    <section id="content" class="ksc-wrap">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{ route('home') }}">@lang('lang.home')</a></li>
                    <li><a href="{{ route('site.messages') }}">@lang('lang.messages')</a></li>
                    <li class="active">{{ __('lang.new_support_request') }}</li>
                </ul>
            </div>
        </div>

        <div class="container">
            @include('layouts.system.alert')
            <div class="ksc-hero">
                <h2><i class="fa fa-plus-circle"></i> {{ __('lang.new_support_request') }}</h2>
                <p>{{ __('lang.support_create_help') }}</p>
            </div>
            <div class="ksc-card ksc-form" style="height:auto;">

                    <form method="post" action="{{ route('site.support.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row form-group">
                            <div class="col-md-8">
                                <label>{{ __('lang.support_department') }}</label>
                                <select name="support_department_id" id="support_department_id" class="form-control" required>
                                    <option value="">{{ __('lang.support_select_department') }}</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}">{{ $department->displayName() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-md-8">
                                <label>{{ __('lang.support_subdepartment') }}</label>
                                <select name="support_subdepartment_id" id="support_subdepartment_id" class="form-control">
                                    <option value="">{{ __('lang.support_select_department_first') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group" id="week-block" style="display:none;">
                            <div class="col-md-8">
                                <label>{{ __('lang.support_week') }}</label>
                                <select name="week_id" id="week_id" class="form-control">
                                    <option value="">{{ __('lang.support_select_week') }}</option>
                                    @foreach($weeks as $week)
                                        <option value="{{ $week->id }}">{{ __('lang.support_week') }} {{ $week->id }} - {{ $week->start_date }} / {{ $week->end_date }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-md-8">
                                <label>{{ __('lang.support_subject') }}</label>
                                <input type="text" name="subject" class="form-control" placeholder="{{ __('lang.support_subject_placeholder') }}">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-md-8">
                                <label>{{ __('lang.support_message_label') }}</label>
                                <textarea name="message" id="support_message" class="form-control" rows="7" required placeholder="{{ __('lang.support_message_placeholder') }}"></textarea>
                                <small class="text-muted">{{ __('lang.support_message_helper') }}</small>
                                <div id="support_suggestions" style="margin-top:12px;"></div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-md-8">
                                <label>{{ __('lang.support_attachments') }}</label>
                                <input type="file" name="attachments[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-md-8">
                                <button class="btn ksc-btn ksc-btn-primary" type="submit">{{ __('lang.support_create_ticket') }}</button>
                                <a href="{{ route('site.messages') }}" class="btn ksc-btn ksc-btn-soft">{{ __('lang.back') }}</a>
                            </div>
                        </div>
                    </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('site/node_modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(function () {
            var i18n = {
                loading: @json(__('lang.support_loading')),
                selectDepartmentFirst: @json(__('lang.support_select_department_first')),
                selectSubdepartment: @json(__('lang.support_select_subdepartment')),
                suggestions: @json(__('lang.support_suggestions'))
            };

            $('#support_department_id, #support_subdepartment_id, #week_id').select2();

            $('#support_department_id').on('change', function () {
                var departmentId = $(this).val();
                $('#support_subdepartment_id').html('<option value="">' + i18n.loading + '</option>');
                $('#week-block').hide();

                if (!departmentId) {
                    $('#support_subdepartment_id').html('<option value="">' + i18n.selectDepartmentFirst + '</option>');
                    return;
                }

                $.get('{{ route('site.support.subdepartments', ['departmentId' => '__DEPT__']) }}'.replace('__DEPT__', departmentId), function (items) {
                    var html = '<option value="">' + i18n.selectSubdepartment + '</option>';

                    items.forEach(function (item) {
                        html += '<option value="' + item.id + '" data-needs-week="' + (item.requires_week ? 1 : 0) + '">' + item.name + '</option>';
                    });

                    $('#support_subdepartment_id').html(html);
                });
            });

            $('#support_subdepartment_id').on('change', function () {
                var requiresWeek = $(this).find('option:selected').data('needs-week');

                if (requiresWeek) {
                    $('#week-block').show();
                } else {
                    $('#week-block').hide();
                    $('#week_id').val('').trigger('change');
                }
            });

            var suggestTimer = null;
            $('#support_message').on('input', function () {
                clearTimeout(suggestTimer);
                var text = $(this).val();

                if (!text || text.length < 10) {
                    $('#support_suggestions').empty();
                    return;
                }

                suggestTimer = setTimeout(function () {
                    $.post('{{ route('site.support.suggest') }}', {
                        _token: '{{ csrf_token() }}',
                        text: text
                    }).done(function (res) {
                        var html = '';
                        if (res.suggestions && res.suggestions.length) {
                            html += '<div class="alert alert-info"><strong>' + i18n.suggestions + '</strong><div style="margin-top:10px;">';
                            res.suggestions.forEach(function (item) {
                                html += '<span class="label label-primary" style="display:inline-block;margin:4px 6px 4px 0;padding:6px 10px;">' + item.label + '</span>';
                            });
                            html += '</div></div>';
                        }
                        $('#support_suggestions').html(html);
                    });
                }, 600);
            });
        });
    </script>
@endsection
