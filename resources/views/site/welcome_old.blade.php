@extends('layouts.site.master')
@section('title',__('lang.home'))
@section('content')
    <section id="content">
        <div id="slider-rev-container">
            <div id="slider-rev">
                <ul>
                    @for($i=1;$i<=5;$i++)
                        @if(!is_null($content['slide_'.$i]))
                            <li data-transition="cube-horizontal" data-saveperformance="on" data-title="Lookbook">
                                <img src="{{url('/content/'.$content['slide_'.$i])}}" alt="slidebg1"
                                     data-lazyload="{{url('/content/'.$content['slide_'.$i])}}"
                                     data-bgposition="center center"
                                     data-bgfit="cover" data-bgrepeat="no-repeat">


                            </li>
                        @endif
                    @endfor

                </ul>
            </div>
        </div>
        <div style="background-color: black;width: 100%">
            <div class="row">
                <div class="col-md-12">
                    <div class="lg-margin"></div>
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-xs-12 service-box-container small-services">
                            <div class="services-box"><span class="small-service-icon small-service-delivery"></span>
                                <h3 style="color: yellow">@lang('lang.fix1_title') <span
                                            class="small-bottom-border"></span></h3>
                                <p style="color: #8b7500">@lang('lang.fix1_desc')</p></div>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12 service-box-container small-services">
                            <div class="services-box"><span class="small-service-icon small-service-customer"></span>
                                <h3 style="color: yellow">@lang('lang.fix2_title') <span
                                            class="small-bottom-border"></span></h3>
                                <p style="color: #8b7500">@lang('lang.fix2_desc')</p></div>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12 service-box-container small-services">
                            <div class="services-box"><span class="small-service-icon small-service-secure"></span>
                                <h3 style="color: yellow">@lang('lang.fix3_title') <span
                                            class="small-bottom-border"></span></h3>
                                <p style="color: #8b7500">@lang('lang.fix3_desc')</p></div>
                        </div>
                    </div>
                    <div class="md-margin2x"></div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <?php
                    if (!\Illuminate\Support\Facades\Auth::check()) {
                        $categories = $categories->where('id', '!=', 8);
                    }
                    ?>
                    @foreach($categories as $category)

                        <div class="latest-items carousel-wrapper">
                            <header class="content-title">
                                <div class="title-bg"><h2 class="title"><a
                                                href="{{route('category.show',$category['id'])}}">{{getDataOfLang($category->name)}}</a>
                                    </h2></div>
                            </header>
                            <div class="carousel-controls">
                                <div id="latest-items-slider-prev" class="carousel-btn carousel-btn-prev"></div>
                                <div id="latest-items-slider-next"
                                     class="carousel-btn carousel-btn-next carousel-space"></div>
                            </div>
                            <div class="latest-items-slider owl-carousel">
                                @if(!is_null($category->available_variations))
                                    @foreach($category->available_variations->shuffle() as $variation)
                                        <?php $product = $variation->product; ?>
                                        <div class="item item-hover">
                                            <div class="item-image-wrapper">
                                                @if($variation->images->count() >0)
                                                    <figure class="item-image-container"><a
                                                                href="{{route('product.show',$product->id)}}"><img
                                                                    src="{{url('uploads/thumbs/lg_thumb_'.$variation->images[0]->url)}}"
                                                                    alt="item1"
                                                                    class="item-image"> <img
                                                                    src="{{url('uploads/thumbs/lg_thumb_'.$variation->images[0]->url)}}"
                                                                    alt="item1  Hover"
                                                                    class="item-image-hover"></a></figure>
                                                @endif
                                                <div class="item-price-container">
                                                    <span class="old-price">{{$product->product_price_discounted}}</span>
                                                    <span class="item-price">{{$product->product_price}}</span>
                                                </div>
                                                @if($product->new==1)<span class="new-rect">New</span>@endif</div>
                                            <div class="item-meta-container">

                                                <h3 class="item-name"><a
                                                            href="{{route('product.show',$product->id)}}">{{getDataOfLang($product->product_name)}}</a>
                                                </h3>

                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div class="xlg-margin"></div>

                    @endforeach

                    <div class="row home-banners">
                        @for($i=1;$i<=3;$i++)
                            <div class="col-md-4 col-sm-4 col-xs-12"><img
                                        @if(!is_null($content['small_img_'.$i]))
                                        src="{{url('content/'.$content['small_img_'.$i])}}"
                                        @else
                                        src="{{url('site')}}/images/middle-banner-{{$i}}.jpg"
                                        @endif

                                        alt="KIAN Middle {{$i}}"
                                        class="img-responsive">
                            </div>
                        @endfor
                    </div>
                    <div class="xlg-margin2x"></div>
                </div>
            </div>
        </div>
        <div id="testimonials-section" class="home-testimonials-section"
             @if(!is_null($content->big_middle_img)) style="background-image: url('/content/{{$content->big_middle_img}}');" @endif>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12  col-md-12 col-sm-12 col-xs-12 ">
                        <h3>Testimonials <span class="small-bottom-border big"></span>
                        </h3>
                        <div class="about-us-testimonials flexslider">
                            <ul class="slides">
                                <li><span class="testimonial-title">Best Service!</span></li>
                                <li><span class="testimonial-title">Fast Support!</span></li>
                                <li><span class="testimonial-title">Quality Design!</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="lg-margin2x"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">


                    <div class="xlg-margin"></div>
                    <div id="latestnews-slider-container" class="carousel-wrapper">
                        <header class="content-title">
                            <div class="title-bg"><h2 class="title">@lang('lang.Latest News')</h2></div>
                        </header>
                        <div class="carousel-controls">
                            <div id="latestnews-slider-prev" class="carousel-btn carousel-btn-prev"></div>
                            <div id="latestnews-slider-next"
                                 class="carousel-btn carousel-btn-next carousel-space"></div>
                        </div>
                        <div class="sm-margin"></div>
                        <div class="row">
                            <ul class="latestnews-slider owl-carousel">

                                <li>
                                    <figure class="latestnews-media-container"><img
                                                @if(!is_null($content['news_img_1']))
                                                src="{{url('content/'.$content['news_img_1'])}}"
                                                @else
                                                src="{{url('site')}}/images/blog/post6-small.jpg"
                                                @endif
                                                alt="lats post"
                                                class="img-responsive"></figure>

                                    {{--<h3><a href="single.html">35% Discount on second purchase!</a></h3>--}}
                                    <p>{!! nl2br(getDataOfLang($content['news1'])) !!}</p>

                                </li>
                                <li>
                                    <figure class="latestnews-media-container"><img
                                                @if(!is_null($content['news_img_2']))
                                                src="{{url('content/'.$content['news_img_2'])}}"
                                                @else
                                                src="{{url('site')}}/images/blog/post7-small.jpg"
                                                @endif
                                                alt="lats post"
                                                class="img-responsive"></figure>

                                    {{--<h3><a href="single.html">35% Discount on second purchase!</a></h3>--}}
                                    <p>{!! nl2br(getDataOfLang($content['news2'])) !!}</p>

                                </li>
                                <li>
                                    <figure class="latestnews-media-container"><img
                                                @if(!is_null($content['news_img_3']))
                                                src="{{url('content/'.$content['news_img_3'])}}"
                                                @else
                                                src="{{url('site')}}/images/blog/post8-small.jpg"
                                                @endif
                                                alt="lats post"
                                                class="img-responsive"></figure>

                                    {{--<h3><a href="single.html">35% Discount on second purchase!</a></h3>--}}
                                    <p>{!! nl2br(getDataOfLang($content['news3'])) !!}</p>

                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="lg-margin2x"></div>
                    <div id="brand-slider-container" class="carousel-wrapper">
                        <header class="content-title">
                            <div class="title-bg"><h2 class="title">@lang('lang.success Partners')</h2></div>
                        </header>
                        <div class="carousel-controls">
                            <div id="brand-slider-prev" class="carousel-btn carousel-btn-prev"></div>
                            <div id="brand-slider-next" class="carousel-btn carousel-btn-next carousel-space"></div>
                        </div>
                        <div class="sm-margin"></div>
                        <div class="row">
                            <div class="brand-slider owl-carousel">
                                @for($i=1;$i<=11;$i++)
                                    <a href="#"><img style="width: 100px;height: 100px"
                                                     src="{{url('site/images/success/'.$i.'.png')}}"
                                                     alt="Brand Logo 11"></a>
                                @endfor

                            </div>
                        </div>
                    </div>
                    <div class="lg-margin"></div>
                </div>
            </div>
        </div>
    </section>

@endsection
@section('scripts')
    <script>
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

    </script>
@endsection