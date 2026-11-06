@extends('layouts.site.master')
@section('title',__('lang.About Us'))
@section('styles')

@endsection

@section('content')

    <section id="content">
        {{--<div id="page-header" class="parallax" style="@if(!is_null($content->about_img)) background-image: url({!!  url('/content/'.$content->about_img)!!} ); @endif background-position: 50% 86px;"><h1>@lang('lang.About Us')<span--}}
        {{--class="small-bottom-border big"></span></h1>--}}
        {{--</div>--}}
        @if(!is_null($content->about_img))
            <img src="{{url('content/'.$content->about_img)}}" style="width: 100%;">
        @endif
        <div class="md-margin2x"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="hero-unit"><h2>@lang('lang.Welcome to KIAN !')</h2>
                    </div>
                    <div id="team-members-slider-container">
                        <header class="content-title">
                            <div class="title-bg"><h2 class="title">@lang('lang.cp_sentence')</h2></div>
                            <div class="xs-margin"></div>
                        </header>

                        <div class="team-member-header clearfix">
                            <div class="row">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <iframe width="100%" height="315" src="https://www.youtube.com/embed/yVOc9mXw_Hw?si=gtgjxwkdLkAKAyPZ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                </div>

                            </div>
                            <br>
                            <br>
                            <div class="row">

                                <div class="col-md-4 col-sm-12 col-xs-12">
                                    <figure><img
                                                src="{{ !is_null($content->cp_img)?'/content/'.$content->cp_img:'/site/images/team/bryant.jpg' }}"
                                                alt="Dawe Bryant" class="img-responsive">
                                    </figure>
                                    <div class="md-margin visible-xs visible-sm"></div>
                                </div>
                                <div class="col-md-8 col-sm-12 col-xs-12">
                                    <div class="team-member-header-meta">
                                        <div class="team-member-name">ALI HAMMAM</div>
                                        <div class="team-member-title">ChairPerson</div>

                                        <blockquote><p>{!! nl2br(getDataOfLang($content->cparticle)) !!}</p>
                                        </blockquote>

                                        <div class="team-member-extra clearfix">
                                            <ul class="d-flex clearfix pull-left">
                                                <li><a style=" width: 25px;height: 25px;color: black;margin: 15px" target="_blank" href="https://www.facebook.com/Ali.Hammam.Official"
                                                    ><img style="width: 25px ; height: 25px" src="{{asset('site/images/facebook.png')}}"></a>
                                                </li>
                                                <li><a style="width: 25px;height: 25px;color: black;margin: 15px" target="_blank" href="https://www.tiktok.com/@_ali_hammam?_t=8oDvE8Oe6yd&_r=1"
                                                    ><img style="width: 25px ; height: 25px" src="{{asset('site/images/tiktok.png')}}"> </a>
                                                </li>
                                                <li><a style="width: 25px;height: 25px;color: black;margin: 15px" target="_blank" href="https://www.instagram.com/ali_hammam90?igsh=a3pqeWFuNjliam42"
                                                    ><img style="width: 25px ; height: 25px" src="{{asset('site/images/instagram.png')}}"></a>
                                                </li>

                                            </ul>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">


                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <header class="content-title"><h2 class="title">@lang('lang.About Us')</h2>
                                <div class="xss-margin"></div>
                            </header>
                            <p>{!! nl2br(getDataOfLang($content->aboutarticle)) !!}</p>
                            <div class="xs-margin"></div>

                            <div class="visible-xs md-margin"></div>
                        </div>

                    </div>
                    <div class="xlg-margin2x"></div>

                </div>
            </div>
        </div>

    </section>

@endsection
@section('scripts')

@endsection