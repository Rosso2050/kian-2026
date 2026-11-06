@extends('layouts.system.master')
@section('title', __('lang.grant_followers'))
@section('content')
@include('layouts.system.alert')
<div class="row page-titles">
    <div class="col-md-8 align-self-center">
        <h3 class="text-themecolor">@lang('lang.grant_followers')</h3>
        <p class="text-muted">@lang('lang.grant_followers_hint') — @lang('lang.available'): {{ $availableCount }}</p>
    </div>
    <div class="col-md-4 text-right">
        <a href="{{ route('admin.followers.index') }}" class="btn btn-secondary btn-sm">@lang('lang.back')</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.followers.grant.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>@lang('lang.owner') IR</label>
                        <input type="text" name="ref_id" class="form-control" value="{{ old('ref_id') }}" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>@lang('lang.count')</label>
                        <input type="number" name="count" class="form-control" min="1" max="500" value="{{ old('count', 1) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>@lang('lang.country') (@lang('lang.optional'))</label>
                        <select name="country_id" id="country_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}" {{ old('country_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->{'name_'.app()->getLocale()} ?? $c->name_en }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>@lang('lang.city') (@lang('lang.optional'))</label>
                        <select name="city_id" id="city_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-1" style="padding-top:28px;">
                    <button type="submit" class="btn btn-success">@lang('lang.grant')</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(function () {
        var cities = @json($cities);
        function fillCities(countryId, selectedCityId) {
            var $city = $('#city_id');
            $city.empty();
            $city.append('<option value="">{{ __("lang.all") }}</option>');
            if (!countryId) return;
            cities.forEach(function (c) {
                if (parseInt(c.country_id) === parseInt(countryId)) {
                    var selected = selectedCityId && parseInt(selectedCityId) === parseInt(c.id) ? 'selected' : '';
                    var name = c['name_{{ app()->getLocale() }}'] ? c['name_{{ app()->getLocale() }}'] : c.name_en;
                    $city.append('<option value="'+c.id+'" '+selected+'>'+name+'</option>');
                }
            });
        }
        fillCities($('#country_id').val(), {{ old('city_id') ? (int) old('city_id') : 'null' }});
        $('#country_id').on('change', function () { fillCities($(this).val(), null); });
    });
</script>
@endsection
