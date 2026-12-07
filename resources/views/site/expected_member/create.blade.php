@extends('layouts.site.master')
@section('title',__('lang.buy_followers'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
<style>
    .stat-card {
        border-radius: 16px;
        padding: 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
        min-height: 150px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        transition: transform .3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    /* ألوان مختلفة تلقائي */
    .stat-0 { background: linear-gradient(135deg, #667eea, #764ba2); }
    .stat-1 { background: linear-gradient(135deg, #43cea2, #185a9d); }
    .stat-2 { background: linear-gradient(135deg, #ff9966, #ff5e62); }
    .stat-3 { background: linear-gradient(135deg, #56ab2f, #a8e063); }

    .stat-title {
        font-size: 18px;
        font-weight: bold;
    }

    .stat-city {
        font-size: 16px;
        opacity: 0.95;
        margin-top: 5px;
    }

    .stat-count {
        position: absolute;
        bottom: 15px;
        right: 20px;
        font-size: 36px;
        font-weight: bold;
        opacity: 0.9;
    }

</style>
@endsection

@section('content')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li><a href="{{route('user.followers.user_list')}}">@lang('lang.followers')</a></li>
                    <li class="active">@lang('lang.buy')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="card">
            @include('layouts.system.alert')
            <form method="post" action="{{route('user.followers.buy_store')}}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="cost" value="{{FollowerPrice}}">
                <div class="row form-group">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h3>@lang('lang.buy_followers') [{{FollowerPrice}} @lang('lang.egp')] </h3>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="count">@lang('lang.count')</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <input required name="count" id="count" class="form-control" type="number" min="1" max="500">
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="total">@lang('lang.total')</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <input name="total" id="total" class="form-control" readonly>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="country_id">@lang('lang.country')</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <select required name="country_id" id="country_id" class="form-control">
                            @foreach(\App\Entities\Country::all() as $country)
                                <option value="{{$country->id}}" {{$country->id==59?'selected':''}}>{{$country['name_'.app()->getLocale()] ?? $country->name_en}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="governorate_id">@lang('lang.governorate')</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <select required name="governorate_id" id="governorate_id" class="form-control">
                            <option value="">{{ __('lang.select') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="city_id">@lang('lang.city')</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <select required name="city_id" id="city_id" class="form-control">
                            <option value="">{{ __('lang.select') }}</option>
                        </select>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12" style="margin-top: 15px;">
                        <button type="submit" class="kian-submit-btn">@lang('lang.buy')</button>
                    </div>
                </div>
            </form>
            </div>
            <div class="row">
                @foreach($totals as $index => $total)
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 mb-3">
                        <div class="stat-card stat-{{ $index % 4 }}">
                            <div class="stat-title">
                                {{ optional($total->Country)['name_'.app()->getLocale()] ?? optional($total->Country)->name_en }}
                            </div>

                            <div class="stat-city">
                                {{ optional($total->Governorate)->name ?? (app()->getLocale() == 'en' ? (optional($total->Governorate)->name_en ?: optional($total->Governorate)->name) : optional($total->Governorate)->name) ?? '-' }}
                                @if(optional($total->City)['name_'.app()->getLocale()] && optional($total->City)['name_'.app()->getLocale()] !== optional($total->Governorate)->name)
                                    - {{ optional($total->City)['name_'.app()->getLocale()] }}
                                @endif
                            </div>

                            <div class="stat-count">
                                {{ $total->total }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </section>

@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>

    <script>
        $('#country_id').select2();
        $('#governorate_id').select2();
        $('#city_id').select2();

        function handleCountryChange(countryId, selectedGovId, selectedCityId) {
            var $gov = $('#governorate_id');
            var $city = $('#city_id');
            var isAr = '{{ app()->getLocale() }}' === 'ar';

            if (!countryId) {
                $gov.empty().append('<option value="">{{ __("lang.select") }}</option>').trigger('change');
                $city.empty().append('<option value="">{{ __("lang.select") }}</option>').trigger('change');
                return;
            }

            $.ajax({
                url: '{{ route("get_governorates") }}?country_id=' + countryId,
                type: 'GET',
                dataType: 'json',
                success: function (states) {
                    $gov.empty();
                    if (states && states.length > 0) {
                        for (var i = 0; i < states.length; i++) {
                            var sName = isAr ? (states[i].name || states[i].name_ar || states[i].name_en) : (states[i].name_en || states[i].name || states[i].name_ar);
                            var isSelected = (selectedGovId && parseInt(selectedGovId) === parseInt(states[i].id)) || (!selectedGovId && i === 0 && states.length === 1);
                            $gov.append('<option value="' + states[i].id + '" ' + (isSelected ? 'selected' : '') + '>' + sName + '</option>');
                        }
                    }
                    $gov.trigger('change');
                    handleGovChange(countryId, $gov.val(), selectedCityId);
                }
            });
        }

        function handleGovChange(countryId, govId, selectedCityId) {
            var $city = $('#city_id');
            var isAr = '{{ app()->getLocale() }}' === 'ar';

            $.ajax({
                url: '{{ route("get_cities") }}?country_id=' + countryId + '&governorate_id=' + (govId || ''),
                type: 'GET',
                dataType: 'json',
                success: function (cities) {
                    $city.empty();
                    if (cities && cities.length > 0) {
                        for (var i = 0; i < cities.length; i++) {
                            var cName = isAr ? (cities[i].name_ar || cities[i].name || cities[i].name_en) : (cities[i].name_en || cities[i].name || cities[i].name_ar);
                            var isSelected = (selectedCityId && parseInt(selectedCityId) === parseInt(cities[i].id)) || (!selectedCityId && i === 0);
                            $city.append('<option value="' + cities[i].id + '" ' + (isSelected ? 'selected' : '') + '>' + cName + '</option>');
                        }
                    }
                    $city.trigger('change');
                }
            });
        }

        $('#country_id').on('change', function () {
            handleCountryChange($(this).val(), null, null);
        });

        $('#governorate_id').on('change', function () {
            handleGovChange($('#country_id').val(), $(this).val(), null);
        });

        $(document).ready(function () {
            $('#count').bind('keyup mouseup', function () {
                if (parseInt($('#count').val()) !== 0) {
                    $('#total').val(parseInt($('#cost').val()) * parseInt($('#count').val()));
                } else {
                    isNaN($('#count').val()) ? $('#total').val(0) : false;
                    $('#total').val(0);
                }
            });

            // Initial load for Egypt (59)
            handleCountryChange($('#country_id').val(), null, null);
        });
    </script>
@endsection
