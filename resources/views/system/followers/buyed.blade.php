@extends('layouts.system.master')
@section('title',__('lang.followers').'|'.__('lang.buyed'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
@include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.followers') - @lang('lang.buyed') ({{$data->total()}})</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            @can('منح الفولورز')
                <a href="{{ route('admin.followers.grant') }}" class="btn btn-success btn-sm">@lang('lang.grant_followers')</a>
            @endcan
            @can('تقرير الفولورز الممنوحة')
                <a href="{{ route('admin.followers.granted') }}" class="btn btn-warning btn-sm">@lang('lang.granted_followers_report')</a>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.followers.buyed') }}" class="mb-3">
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
                        <label>@lang('lang.owner') IR</label>
                        <input type="text" name="owner_ref" class="form-control" value="{{ request('owner_ref') }}">
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.grant_type')</label>
                        <select name="is_granted" class="form-control">
                            <option value="">@lang('lang.all')</option>
                            <option value="1" {{ request('is_granted') === '1' ? 'selected' : '' }}>@lang('lang.granted')</option>
                            <option value="0" {{ request('is_granted') === '0' ? 'selected' : '' }}>@lang('lang.purchased')</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-2">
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
                    <div class="col-md-6" style="padding-top:28px;">
                        <button type="submit" class="btn btn-secondary">@lang('lang.filter')</button>
                        <a href="{{ route('admin.followers.buyed') }}" class="btn btn-light">@lang('lang.reset')</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table" id="example">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.owner')</th>
                        <th>@lang('lang.fullname')</th>
                        <th>@lang('lang.mobile')</th>
                        <th>@lang('lang.age')</th>
                        <th>@lang('lang.country')</th>
                        <th>@lang('lang.governorate')</th>
                        <th>@lang('lang.city')</th>
                        <th>@lang('lang.grant_type')</th>
                        <th>@lang('lang.fb')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->Owner)
                                    {{ $item->Owner->fullname }} [{{ $item->Owner->ref_id }}]
                                @endif
                            </td>
                            <td>{{ $item->fullname }}</td>
                            <td>{{ $item->mobile }}</td>
                            <td>{{ $item->age }}</td>
                            <td>{{ optional($item->Country)['name_'.app()->getLocale()] ?? optional($item->Country)->name_ar ?? '-' }}</td>
                            <td>{{ optional($item->Governorate)->name ?? (app()->getLocale() == 'en' ? (optional($item->Governorate)->name_en ?: optional($item->Governorate)->name) : optional($item->Governorate)->name) ?? optional($item->City)->name_ar ?? '-' }}</td>
                            <td>{{ optional($item->City)['name_'.app()->getLocale()] ?? optional($item->City)->name_ar ?? '-' }}</td>
                            <td>
                                @if(optional($item->Dist)->is_granted)
                                    <span class="badge badge-success">@lang('lang.granted')</span>
                                @else
                                    <span class="badge badge-primary">@lang('lang.purchased')</span>
                                @endif
                            </td>
                            <td>
                                @if($item->fb)
                                    <a target="_blank" class="btn-sm btn-info" href="{{ $item->fb }}">@lang('lang.fb')</a>
                                @endif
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
            var filterGovId = {{ request('governorate_id') ? (int) request('governorate_id') : 'null' }};
            var filterCityId = {{ request('city_id') ? (int) request('city_id') : 'null' }};
            var isAr = '{{ app()->getLocale() }}' === 'ar';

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

            var initCountry = $('#filter_country_id').val();
            fillFilterStates(initCountry, filterGovId);
            var initGov = $('#filter_governorate_id').val() || filterGovId;
            fillFilterCities(initCountry, initGov, filterCityId);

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
