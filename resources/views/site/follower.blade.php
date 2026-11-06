@extends('layouts.site.master')
@section('title',__('lang.followers'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>

@endsection

@section('content')
    <section id="content">

        @if (!empty($content['followers_img_1']) || !empty($content['followers_img_2']) || !empty($content['followers_img_3'])|| !empty($content['followers_img_4'])|| !empty($content['followers_img_5']))
        <div id="slider-rev-container">
            <div id="slider-rev">
                <ul>
                    @for($i=1;$i<=5;$i++)
                        @if(!is_null($content['followers_img_'.$i]))
                            <li data-transition="cube-horizontal" data-saveperformance="on" >
                                <img src="{{url('site')}}/images/revslider/dummy.png" alt="Make Money With KIAN {{$i}}"
                                     data-lazyload="{{url('/content/'.$content['followers_img_'.$i])}}"
                                     data-bgposition="center center"
                                     data-bgfit="cover" data-bgrepeat="no-repeat">


                            </li>
                        @endif
                    @endfor

                </ul>
            </div>
        </div>
        @endif
        <div class="container">
            @include('layouts.system.alert')

            <form method="post" action="{{route('followers.store')}}" enctype="multipart/form-data" id="VisitorsLogForm" onsubmit="return validateRecaptcha();">
                @csrf
                <div class="row form-group">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        @if (!is_null($content['followers_video']) )
    <video
        id="videoElement"
        style="width:100%"
        autoplay
        muted
        playsinline
        controls
    >
        <source src="{{ url('content/'.$content['followers_video']) }}" type="video/mp4">
        Your browser does not support HTML video.
    </video>

    
<button
        id="unmuteButton"
        type="button"
        style="
            position:absolute;
            bottom:15px;
            right:15px;
            z-index:10;
            padding:10px 14px;
            border-radius:30px;
            background:#f0ad4e;
            border:none;
        "
    >
        🔊 تشغيل الصوت
    </button>
@endif
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h3 class="text-white bg-info text-center" style="padding: 10px 0px;border-radius: 5px;">@lang('lang.join Us Now')</h3>
                    </div>
                </div>
                <div class="row form-group">

                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="fullname">@lang('lang.fullname')</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <input name="fullname" id="fullname" maxlength="200" required class="form-control">
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="mobile">@lang('lang.mobile')</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <input type="tel" minlength="11" maxlength="15" required name="mobile" id="mobile"
                               class="form-control">
                    </div>

                </div>
                <div class="row form-group">
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="fb">@lang('lang.fb') <small class="text-info"> (@lang('lang.optional'))</small></label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <input type="url" name="fb" id="fb" class="form-control" placeholder="@lang('lang.optional')">
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="age">@lang('lang.age')</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <input required name="age" type="number" min="16" max="60" id="age" class="form-control">
                    </div>

                </div>
                <div class="row form-group">
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="fullname">@lang('lang.country')</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <select required onchange="select_change('#country_id', '#city_id', '{{route('get_cities')}}')"
                                name="country_id" id="country_id" class="form-control">
                            @foreach($countries as $country)
                                <option value="{{$country->id}}" {{$country->id==59?'selected':''}}>{{$country['name_'.app()->getLocale()]}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label for="fullname">@lang('lang.city')</label>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <select required name="city_id" id="city_id" class="form-control">
                            @foreach($countries->where('id',59)->first()->cities as $city)
                                <option value="{{$city->id}}">{{$city['name_'.app()->getLocale()]}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="g-recaptcha" data-sitekey="6Lel1LUjAAAAAHDoDaXrXIZag00Bi2V4XbWm1mEg"></div>
                        <br/>
                        <button type="submit" class="btn btn-info btn-block">@lang('lang.send_data')</button>
                    </div>
                </div>
            </form>
        </div>

    </section>

@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>
    


<script>
document.addEventListener('DOMContentLoaded', function () {
    const video = document.getElementById('videoElement');
    const unmuteButton = document.getElementById('unmuteButton');

    if (!video || !unmuteButton) return;

    // autoplay muted (آمن)
    video.play().catch(() => {});

    unmuteButton.addEventListener('click', function () {
        video.muted = !video.muted;

        if (!video.muted) {
            video.play().catch(() => {});
            unmuteButton.innerText = '🔇 كتم الصوت';
        } else {
            unmuteButton.innerText = '🔊 تشغيل الصوت';
        }
    });
});
</script>

  

    
    <script>
     @if (!empty($content['followers_img_1']) || !empty($content['followers_img_2']) || !empty($content['followers_img_3'])|| !empty($content['followers_img_4'])|| !empty($content['followers_img_5']))
        jQuery("#slider-rev").revolution({
            delay: 5e3,
            startwidth: 1170,
            startheight: 500,
            onHoverStop: "true",
            hideThumbs: 250,
            navigationHAlign: "center",
            navigationVAlign: "bottom",
            navigationHOffset: 0,
            navigationVOffset: 20,
            soloArrowLeftHalign: "left",
            soloArrowLeftValign: "center",
            soloArrowLeftHOffset: 0,
            soloArrowLeftVOffset: 0,
            soloArrowRightHalign: "right",
            soloArrowRightValign: "center",
            soloArrowRightHOffset: 0,
            soloArrowRightVOffset: 0,
            touchenabled: "on",
            stopAtSlide: -1,
            stopAfterLoops: -1,
            dottedOverlay: "none",
            fullWidth: "on",
            spinned: "spinner3",
            shadow: 0,
            hideTimerBar: "on"
        })
@endif
        $('#country_id').select2();
        $('#city_id').select2();


    </script>

@endsection