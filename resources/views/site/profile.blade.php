@extends('layouts.site.master')
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>

@endsection

@section('content')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.Home')</a></li>
                    <li class="active">@lang('lang.update') @lang('lang.profile')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            @include('layouts.system.alert')
            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                            @if(!is_null($user->photo))<img src="{{url('users/'.$user->photo)}}" style="width: 100px;float: right;">@endif
                        </div>
                        <div class="col-md-8 col-sm-8 col-xs-8">
                            <header class="content-title"><h1
                                        class="title">@lang('lang.update') @lang('lang.profile')</h1>
                            </header>
                        </div>

                    </div>
                    <br>


                    <form action="{{route('site.profile.update')}}" method="post" id="register-form"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-lg-2 col-md-2 col-sm-2 hidden-4">

                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8">
                                <div class="input-group"><span class="input-group-addon">
                                        <span class="input-icon input-icon-user"></span>
                                        <span class="input-text">@lang('lang.referral_ir') *</span></span>
                                    <label class="form-control input-lg bg-dark text-white">{{$user->referrer->fullname.'['.$user->referrer->ref_id.']'}}</label>

                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-4">

                            </div>
                        </div>
                        <div id="register_step_2">
                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 hidden-xs"></div>
                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                    <fieldset>
                                        <h2 class="sub-title">@lang('lang.YOUR PERSONAL DETAILS')</h2>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.fullname') *</span>
                                            </span>
                                            <label class="form-control input-lg bg-dark text-white">{{$user->fullname.'['.$user->ref_id.']'}}</label>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                @if(!is_null($user->photo))
                                                    <span class="input-icon "><img src="{{url('users/'.$user->photo)}}" style="width: 20px;height: 20px"></span>
                                                @else
                                                    <span class="input-icon input-icon-user"></span>
                                                @endif
                                                <span class="input-text">@lang('lang.photo') *</span>
                                            </span>
                                            <input type="file" name="photo" id="photo"
                                                   class="form-control input-lg">
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-phone"></span>
                                                <span class="input-text">@lang('lang.mobile') *</span>
                                            </span>
                                            <label class="form-control input-lg bg-dark text-white">{{$user->mobile}}</label>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-email"></span>
                                                <span class="input-text">@lang('lang.email') *</span>
                                            </span>
                                            <input type="text" value="{{$user->email}}" name="email" id="email"
                                                   
                                                   class="form-control input-lg">
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-subject"></span>
                                                <span class="input-text">@lang('lang.national_id') *</span>
                                            </span>
                                            <label class="form-control input-lg bg-dark text-white">{{$user->national_id}}</label>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.gender') *</span>
                                            </span>
                                            <label class="form-control input-lg bg-dark text-white">{{GENDERS[$user->gender][app()->getLocale()]}}</label>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.heir_name') *</span>
                                            </span>
                                            <input disabled="" type="text" value="{{$user->heir_name}}"
                                                   class="form-control input-lg" name="heir_name" id="heir_name">
                                        </div>

                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.heir_relation') *</span>
                                            </span>
                                            <select disabled=""  class="form-control input-lg" name="heir_relationship"
                                                     id="heir_relationship">
                                                <option value=""> - -</option>
                                                @foreach(RELATIONS as $i=>$item)
                                                    <option {{$user->heir_relationship==$i?'selected':''}} value="{{$i}}">{{$item[app()->getLocale()]}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.team') *</span>
                                            </span>
                                            <label class="form-control input-lg bg-dark text-white">{{$user->team->title}}</label>
                                        </div>

                                    </fieldset>
                                    <fieldset>
                                        <h2 class="sub-title">@lang('lang.address')</h2>

                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-country"></span>
                                                <span class="input-text">@lang('lang.country') *</span>
                                            </span>
                                            <select onchange="select_change('#country_id', '#city_id', '{{route('get_cities')}}')"
                                                    name="country_id" id="country_id" 
                                                    class="form-control input-lg">
                                                @foreach(\App\Entities\Country::all() as $item)
                                                    <option value="{{$item->id}}" {{$item->id==$user->country_id?'selected':''}}>{{$item['name_'.app()->getLocale()] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-city"></span>
                                                <span class="input-text">@lang('lang.city') *</span>
                                            </span>
                                            <select  class="form-control input-lg" name="city_id"
                                                    id="city_id">
                                                <option value=""> - -</option>
                                                @foreach(\App\Entities\City::where('country_id',$user->country_id)->get() as $item)
                                                    <option {{$item->id==$user->city_id?'selected':''}} value="{{$item->id}}">{{$item['name_'.app()->getLocale()] }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-address"></span>
                                                <span class="input-text">@lang('lang.address') *</span>
                                            </span>
                                            <input type="text" value="{{$user->address}}" name="address" id="address"
                                                   
                                                   class="form-control input-lg">
                                        </div>
                                    </fieldset>
                                    <fieldset><h2 class="sub-title">YOUR PASSWORD</h2>
                                        <div class="input-group"><span class="input-group-addon"><span
                                                        class="input-icon input-icon-password"></span><span
                                                        class="input-text">Password*</span></span>
                                            <input type="password" name="password" id="password"
                                                   
                                                   class="form-control input-lg"
                                                   placeholder="Your Password">
                                        </div>
                                        <div class="input-group"><span class="input-group-addon"><span
                                                        class="input-icon input-icon-password"></span><span
                                                        class="input-text">Password*</span></span> <input
                                                    type="password" name="password_confirmation"
                                                    id="password_confirmation"
                                                    
                                                    class="form-control input-lg"
                                                    placeholder="Your Password">
                                        </div>
                                    </fieldset>

                                    <input type="submit" value="@lang('lang.update')"
                                           class="btn btn-custom-2 btn-block md-margin">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 hidden-xs"></div>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </section>

@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>

    <script>
        $('#country_id').select2();
        $('#city_id').select2();


    </script>

@endsection