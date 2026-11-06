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
                        <label>@lang('lang.city')</label>
                        <select name="city_id" id="filter_city_id" class="form-control">
                            <option value="">@lang('lang.all')</option>
                        </select>
                    </div>
                    <div class="col-md-8" style="padding-top:28px;">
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
                            <td>{{ optional($item->Country)['name_'.app()->getLocale()] }}</td>
                            <td>{{ optional($item->City)['name_'.app()->getLocale()] }}</td>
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

            var cities = @json($cities);
            var filterCityId = {{ request('city_id') ? (int) request('city_id') : 'null' }};

            function fillFilterCities(countryId, selectedCityId) {
                var $city = $('#filter_city_id');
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

            fillFilterCities($('#filter_country_id').val(), filterCityId);
            $('#filter_country_id').on('change', function () {
                fillFilterCities($(this).val(), null);
            });
        });
    </script>
@endsection
