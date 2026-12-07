@extends('layouts.system.master')
@section('title',__('lang.followers'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
@include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.followers') ({{$data->total()}})</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            @can('منح الفولورز')
                <a href="{{ route('admin.followers.grant') }}" class="btn btn-success btn-sm">@lang('lang.grant_followers')</a>
            @endcan
            <a href="{{ route('admin.followers.import') }}" class="btn btn-info btn-sm">
                <i class="fa fa-file-excel-o"></i> @lang('lang.import_followers')
            </a>
            @can('تقرير الفولورز الممنوحة')
                <a href="{{ route('admin.followers.granted') }}" class="btn btn-warning btn-sm">@lang('lang.granted_followers_report')</a>
            @endcan
        </div>
    </div>

    <div class="card border-info">
        <div class="card-header bg-info text-white">
            <strong><i class="fa fa-upload"></i> @lang('lang.import_followers')</strong>
            <a href="{{ route('admin.followers.import.sample') }}" class="btn btn-sm btn-light float-right">
                @lang('lang.download_sample')
            </a>
        </div>
        <div class="card-body">
            <p class="mb-2 text-muted">@lang('lang.followers_import_help_short')</p>
            <form method="POST" action="{{ route('admin.followers.import.store') }}" enctype="multipart/form-data" class="form-inline">
                @csrf
                <div class="form-group mr-2">
                    <input type="file" name="file" class="form-control-file" accept=".csv,.xlsx,.txt" required>
                </div>
                <button type="submit" class="btn btn-primary">@lang('lang.upload')</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="col-md-12">
                <form method="POST" action="{{ route('admin.followers.store') }}" class="form-inline">
                    @csrf
                    <div class="form-group mr-2">
                        <label class="mr-1">@lang('lang.fullname')</label>
                        <input type="text" name="fullname" class="form-control" value="{{ old('fullname') }}" required>
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1">@lang('lang.mobile')</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}" required>
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1">@lang('lang.age')</label>
                        <input type="number" name="age" class="form-control" value="{{ old('age') }}" min="0" max="120">
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1">@lang('lang.country')</label>
                        <select name="country_id" id="country_id" class="form-control" required>
                            <option value="">{{ __('lang.select') }}</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}" {{ (old('country_id') ? old('country_id') == $c->id : (isset($defaultCountryId) && $defaultCountryId == $c->id)) ? 'selected' : '' }}>
                                    {{ $c->{'name_'.app()->getLocale()} ?? $c->name_en }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1">@lang('lang.governorate')</label>
                        <select name="governorate_id" id="governorate_id" class="form-control" required>
                            <option value="">{{ __('lang.select') }}</option>
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1">@lang('lang.city')</label>
                        <select name="city_id" id="city_id" class="form-control" required>
                            <option value="">{{ __('lang.select') }}</option>
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label class="mr-1">FB</label>
                        <input type="url" name="fb" class="form-control" value="{{ old('fb') }}" placeholder="https://facebook.com/...">
                    </div>
                    <button type="submit" class="btn btn-primary">@lang('lang.add')</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.followers.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-2">
                        <label>@lang('lang.date_from')</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.date_to')</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.fullname')</label>
                        <input type="text" name="name" class="form-control" value="{{ request('name') }}">
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.mobile')</label>
                        <input type="text" name="mobile" class="form-control" value="{{ request('mobile') }}">
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.country')</label>
                        <select name="country_id" id="filter_country_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                            @foreach($countries as $c)
                                <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->{'name_'.app()->getLocale()} ?? $c->name_en }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.governorate')</label>
                        <select name="governorate_id" id="filter_governorate_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.city')</label>
                        <select name="city_id" id="filter_city_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                        </select>
                    </div>
                </div>
                <div class="mt-2">
                    <button type="submit" class="btn btn-secondary">@lang('lang.filter')</button>
                    <a href="{{ route('admin.followers.index') }}" class="btn btn-light">@lang('lang.reset')</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table" id="example">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.fullname')</th>
                        <th>@lang('lang.mobile')</th>
                        <th>@lang('lang.age')</th>
                        <th>@lang('lang.country')</th>
                        <th>@lang('lang.governorate')</th>
                        <th>@lang('lang.city')</th>
                        <th>@lang('lang.fb')</th>
                        <th>@lang('lang.actions')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->fullname }}</td>
                            <td>{{ $item->mobile }}</td>
                            <td>{{ $item->age }}</td>
                            <td>{{ optional($item->Country)['name_'.app()->getLocale()] ?? optional($item->Country)->name_ar ?? '-' }}</td>
                            <td>{{ optional($item->Governorate)->name ?? (app()->getLocale() == 'en' ? (optional($item->Governorate)->name_en ?: optional($item->Governorate)->name) : optional($item->Governorate)->name) ?? optional($item->City)->name_ar ?? '-' }}</td>
                            <td>{{ optional($item->City)['name_'.app()->getLocale()] ?? optional($item->City)->name_ar ?? '-' }}</td>
                            <td>
                                @if($item->fb)
                                    <a target="_blank" class="btn-sm btn-info" href="{{ $item->fb }}">@lang('lang.fb')</a>
                                @endif
                            </td>
                            <td>
                                <a href="javascript:void(0)"
                                   onclick="confirm('Confirm تأكيد')?window.location.href='{{ route('admin.followers.delete', $item->id) }}':''"
                                   class="btn btn-danger"><i class="fa fa-minus-square text-white"></i> @lang('lang.delete')
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <nav>{{ $data->links() }}</nav>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                paging: false,
                "bSort": false,
            });

            var states = @json($states);
            var cities = @json($cities);
            var defaultCountryId = {{ isset($defaultCountryId) ? (int)$defaultCountryId : 'null' }};
            var defaultGovId = {{ isset($defaultGovId) ? (int)$defaultGovId : 'null' }};
            var defaultCityId = {{ isset($defaultCityId) ? (int)$defaultCityId : 'null' }};
            var oldGovId = {{ old('governorate_id') ? (int)old('governorate_id') : 'null' }};
            var oldCityId = {{ old('city_id') ? (int)old('city_id') : 'null' }};
            var filterGovId = {{ request('governorate_id') ? (int) request('governorate_id') : 'null' }};
            var filterCityId = {{ request('city_id') ? (int) request('city_id') : 'null' }};
            var isAr = '{{ app()->getLocale() }}' === 'ar';

            function fillStates($select, countryId, selectedGovId) {
                $select.empty();
                $select.append('<option value="">{{ __("lang.select") }}</option>');
                if (!countryId) return;
                var filtered = states.filter(function (s) {
                    return parseInt(s.country_id) === parseInt(countryId);
                });
                filtered.forEach(function (s, index) {
                    var selected = (selectedGovId && parseInt(selectedGovId) === parseInt(s.id)) || (!selectedGovId && filtered.length === 1 && index === 0) ? 'selected' : '';
                    var name = isAr ? (s.name || s.name_en) : (s.name_en || s.name);
                    $select.append('<option value="'+s.id+'" '+selected+'>'+name+'</option>');
                });
            }

            function fillCities($select, countryId, govId, selectedCityId) {
                $select.empty();
                $select.append('<option value="">{{ __("lang.select") }}</option>');
                if (!countryId) return;
                var filtered = cities.filter(function (c) {
                    if (govId) {
                        return parseInt(c.state_id) === parseInt(govId) || (parseInt(c.country_id) === parseInt(countryId) && !c.state_id);
                    }
                    return parseInt(c.country_id) === parseInt(countryId);
                });
                filtered.forEach(function (c, index) {
                    var selected = (selectedCityId && parseInt(selectedCityId) === parseInt(c.id)) || (!selectedCityId && filtered.length === 1 && index === 0) ? 'selected' : '';
                    var name = c['name_{{ app()->getLocale() }}'] ? c['name_{{ app()->getLocale() }}'] : (c.name_ar || c.name_en);
                    $select.append('<option value="'+c.id+'" '+selected+'>'+name+'</option>');
                });
            }

            function fillFilterStates(countryId, selectedGovId) {
                var $gov = $('#filter_governorate_id');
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

            function fillFilterCities(countryId, govId, selectedCityId) {
                var $city = $('#filter_city_id');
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

            // Init Add form
            var initialCountry = $('#country_id').val() || defaultCountryId;
            if (initialCountry) {
                $('#country_id').val(initialCountry);
                var targetGovId = oldGovId || defaultGovId;
                fillStates($('#governorate_id'), initialCountry, targetGovId);
                var activeGovId = $('#governorate_id').val() || targetGovId;
                var targetCityId = oldCityId || defaultCityId;
                fillCities($('#city_id'), initialCountry, activeGovId, targetCityId);
            }

            $('#country_id').on('change', function () {
                var cId = $(this).val();
                fillStates($('#governorate_id'), cId, null);
                var gId = $('#governorate_id').val();
                fillCities($('#city_id'), cId, gId, null);
            });

            $('#governorate_id').on('change', function () {
                var cId = $('#country_id').val();
                var gId = $(this).val();
                fillCities($('#city_id'), cId, gId, null);
            });

            // Init Filter form
            var initFilterCountry = $('#filter_country_id').val();
            fillFilterStates(initFilterCountry, filterGovId);
            var initFilterGov = $('#filter_governorate_id').val() || filterGovId;
            fillFilterCities(initFilterCountry, initFilterGov, filterCityId);

            $('#filter_country_id').on('change', function () {
                var cId = $(this).val();
                fillFilterStates(cId, null);
                fillFilterCities(cId, $('#filter_governorate_id').val(), null);
            });

            $('#filter_governorate_id').on('change', function () {
                var cId = $('#filter_country_id').val();
                var gId = $(this).val();
                fillFilterCities(cId, gId, null);
            });
        });
    </script>
@endsection
