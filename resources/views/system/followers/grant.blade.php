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
                <div class="col-md-1">
                    <div class="form-group">
                        <label>@lang('lang.count')</label>
                        <input type="number" name="count" class="form-control" min="1" max="500" value="{{ old('count', 1) }}" required>
                    </div>
                </div>
                <div class="col-md-2">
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
                <div class="col-md-2">
                    <div class="form-group">
                        <label>@lang('lang.governorate') (@lang('lang.optional'))</label>
                        <select name="governorate_id" id="governorate_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label>@lang('lang.city') (@lang('lang.optional'))</label>
                        <select name="city_id" id="city_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2" style="padding-top:28px;">
                    <button type="submit" class="btn btn-success btn-block">@lang('lang.grant')</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(function () {
        var states = @json($states);
        var cities = @json($cities);
        var oldGovId = {{ old('governorate_id') ? (int) old('governorate_id') : 'null' }};
        var oldCityId = {{ old('city_id') ? (int) old('city_id') : 'null' }};
        var isAr = '{{ app()->getLocale() }}' === 'ar';

        function fillStates(countryId, selectedGovId) {
            var $gov = $('#governorate_id');
            $gov.empty();
            $gov.append('<option value="">{{ __("lang.all") }}</option>');
            if (!countryId) return;
            var filtered = states.filter(function (s) {
                return parseInt(s.country_id) === parseInt(countryId);
            });
            filtered.forEach(function (s) {
                var selected = selectedGovId && parseInt(selectedGovId) === parseInt(s.id) ? 'selected' : '';
                var name = isAr ? (s.name || s.name_en) : (s.name_en || s.name);
                $gov.append('<option value="'+s.id+'" '+selected+'>'+name+'</option>');
            });
        }

        function fillCities(countryId, govId, selectedCityId) {
            var $city = $('#city_id');
            $city.empty();
            $city.append('<option value="">{{ __("lang.all") }}</option>');
            if (!countryId && !govId) return;
            var filtered = cities.filter(function (c) {
                if (govId) {
                    return parseInt(c.state_id) === parseInt(govId) || (countryId && parseInt(c.country_id) === parseInt(countryId) && !c.state_id);
                }
                return parseInt(c.country_id) === parseInt(countryId);
            });
            filtered.forEach(function (c) {
                var selected = selectedCityId && parseInt(selectedCityId) === parseInt(c.id) ? 'selected' : '';
                var name = c['name_{{ app()->getLocale() }}'] ? c['name_{{ app()->getLocale() }}'] : (c.name_ar || c.name_en);
                $city.append('<option value="'+c.id+'" '+selected+'>'+name+'</option>');
            });
        }

        var initCountry = $('#country_id').val();
        fillStates(initCountry, oldGovId);
        var initGov = $('#governorate_id').val() || oldGovId;
        fillCities(initCountry, initGov, oldCityId);

        $('#country_id').on('change', function () {
            var cId = $(this).val();
            fillStates(cId, null);
            fillCities(cId, $('#governorate_id').val(), null);
        });

        $('#governorate_id').on('change', function () {
            var cId = $('#country_id').val();
            var gId = $(this).val();
            fillCities(cId, gId, null);
        });
    });
</script>
@endsection
