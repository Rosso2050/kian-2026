@extends('layouts.system.master')
@section('title', __('lang.payment_settings'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">{{ __('lang.payment_settings') }}</h3>
                <small class="text-muted">{{ __('lang.payment_settings_help') }}</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.payment_settings.update') }}">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>{{ __('lang.payment_method') }}</th>
                                <th class="text-center" style="width:160px;">{{ __('lang.status') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <strong>{{ __('lang.ec') }}</strong>
                                    <br><small class="text-muted">{{ __('lang.payment_settings_ec_hint') }}</small>
                                </td>
                                <td class="text-center align-middle">
                                    <label class="mb-0" style="cursor:pointer;">
                                        <input type="checkbox" name="ec_enabled" value="1"
                                               {{ old('ec_enabled', $settings->ec_enabled) ? 'checked' : '' }}>
                                        <span class="ml-1">{{ __('lang.enabled') }}</span>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>{{ __('lang.fawaterk_online') }}</strong>
                                    <br><small class="text-muted">{{ __('lang.payment_settings_fawaterk_hint') }}</small>
                                </td>
                                <td class="text-center align-middle">
                                    <label class="mb-0" style="cursor:pointer;">
                                        <input type="checkbox" name="fawaterk_enabled" value="1"
                                               {{ old('fawaterk_enabled', $settings->fawaterk_enabled) ? 'checked' : '' }}>
                                        <span class="ml-1">{{ __('lang.enabled') }}</span>
                                    </label>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('lang.save') }}</button>
                </form>
            </div>
        </div>
    </section>
@endsection
