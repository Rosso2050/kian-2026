@extends('layouts.site.master')
@section('title',__('lang.Contact Us'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>

@endsection

@section('content')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.Contact Us')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row form-group">

                <div class="col-md-12 col-sm-12 col-xs-12">
                    <header class="content-title"><h1 class="title">@lang('lang.Contact Us')</h1>
                        <p class="title-desc">@lang('lang.We love to here from you. Lets get in touch.')</p></header>
                    <div class="xs-margin"></div>
                    @if(!is_null($content->contact_us_img))
                            <img src="{{url('content/'.$content->contact_us_img)}}" style="width: 100%;">
                    @endif


                    @include('layouts.system.alert')
                    <form action="{{route('contact.store')}}" method="post" id="contact-form"
                          enctype="multipart/form-data">
                        @csrf
                        @if(\Illuminate\Support\Facades\Auth::check())
                            @include('site.contact.partials.user')
                        @else
                            @include('site.contact.partials.guest')
                        @endif

                        <div class="row form-group">
                            <div class="col-md-12 col-sm-12 col-xs-12 ">
                                <button class="btn btn-block btn-primary text-white">@lang('lang.send')</button>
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
        $('#category_id').select2();
        $('#city_id').select2();


    </script>

@endsection