@extends('layouts.site.master')
@section('styles')
    <link rel="stylesheet" href="{{url('site')}}/css/jquery.orgchart.css">
@endsection
@section('content')
    <section id="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div id="slider-rev-container">
                        <div id="slider-rev">
                            <ul>
                                <li data-transition="cube-horizontal" data-saveperformance="on" data-title="Lookbook">
                                    <img src="{{url('site')}}/images/revslider/dummy.png" alt="slidebg1"
                                         data-lazyload="{{url('site')}}/images/homeslider/slide1.jpg" data-bgposition="center center"
                                         data-bgfit="cover" data-bgrepeat="no-repeat">
                                    <div class="tp-caption rev-title sft stt" data-x="460" data-y="100" data-speed="800"
                                         data-start="900" data-easing="Power3.easeIn" data-endspeed="300">Lookbook
                                    </div>
                                    <div class="tp-caption sft stt" data-x="540" data-y="180" data-speed="900"
                                         data-start="1300" data-easing="Power3.easeIn">
                                        <div class="rev-hr"><img src="{{url('site')}}/images/sprites/slider-icon.png" alt="slider-icon">
                                        </div>
                                    </div>
                                    <div class="tp-caption rev-subtitle skewfromleftshort stl" data-x="400" data-y="215"
                                         data-speed="1200" data-start="1700" data-easing="Power3.easeIn"
                                         data-endspeed="300">Spring-Summer 2014
                                    </div>
                                    <div class="tp-caption rev-text skewfromrightshort str" data-x="340" data-y="270"
                                         data-speed="1000" data-start="2100" data-easing="Power3.easeIn"
                                         data-endspeed="300">Praesent arcu urna, cursus sit amet condimentum id, dapibus
                                        mauris. Sed ante massa pellentesque luctus, magna.
                                    </div>
                                    <div class="tp-caption sfb stb" data-x="510" data-y="345" data-speed="1000"
                                         data-start="2500" data-easing="Power3.easeIn" data-endspeed="300"><a href="#"
                                                                                                              class="btn btn-custom-3">Take
                                            Look</a></div>
                                </li>
                                <li data-transition="cube-horizontal" data-saveperformance="on" data-title="New Season">
                                    <img src="{{url('site')}}/images/revslider/dummy.png" alt="slidebg2"
                                         data-lazyload="{{url('site')}}/images/homeslider/slide2.jpg" data-bgposition="center center"
                                         data-bgfit="cover" data-bgrepeat="no-repeat">
                                    <div class="tp-caption rev-title sft stt" data-x="438" data-y="100" data-speed="800"
                                         data-start="900" data-easing="Power3.easeIn" data-endspeed="300">New Season
                                    </div>
                                    <div class="tp-caption sft stt" data-x="540" data-y="180" data-speed="900"
                                         data-start="1300" data-easing="Power3.easeIn">
                                        <div class="rev-hr"><img src="{{url('site')}}/images/sprites/slider-icon2.png"
                                                                 alt="slider-icon2"></div>
                                    </div>
                                    <div class="tp-caption rev-subtitle skewfromleftshort stl" data-x="330" data-y="215"
                                         data-speed="1200" data-start="1700" data-easing="Power3.easeIn"
                                         data-endspeed="300">New reason to save the money.
                                    </div>
                                    <div class="tp-caption rev-text skewfromrightshort str" data-x="340" data-y="270"
                                         data-speed="1000" data-start="2100" data-easing="Power3.easeIn"
                                         data-endspeed="300">Harvest the season’s colors, patterns and textures in our
                                        new fall collection.
                                    </div>
                                    <div class="tp-caption sfb stb" data-x="510" data-y="345" data-speed="1000"
                                         data-start="2500" data-easing="Power3.easeIn" data-endspeed="300"><a href="#"
                                                                                                              class="btn btn-custom-3">Shop
                                            Now</a></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="lg-margin"></div>
                    <div class="row">
                        <div class="col-md-4 col-sm-4 col-xs-12 service-box-container small-services">
                            <div class="services-box"><span class="small-service-icon small-service-delivery"></span>
                                <h3><a href="#">Responcive Design</a> <span class="small-bottom-border"></span></h3>
                                <p>Cras pellentesque, nisi ac tempus pellentesque, orci sem commodo urna,amet egestas
                                    ipsum orci sit amet tellus. Mauris eu ante felis.</p></div>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12 service-box-container small-services">
                            <div class="services-box"><span class="small-service-icon small-service-customer"></span>
                                <h3><a href="#">Powerful Amin Panel</a> <span class="small-bottom-border"></span></h3>
                                <p>Etiam dapibus mattis sapien, blandit molestie nunc venenatis ut. Phasellus imperdiet
                                    lacinia est, nec convallis dolor aliquet ac.</p></div>
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12 service-box-container small-services">
                            <div class="services-box"><span class="small-service-icon small-service-secure"></span>
                                <h3><a href="#">Awesome Sliders</a> <span class="small-bottom-border"></span></h3>
                                <p>Duis a dignissim nulla. Phasellus lacinia aliquam lorem, a consequat erat interdum
                                    nec. Aenean ut leo sem, id gravida tortor.</p></div>
                        </div>
                    </div>
                    <div class="md-margin2x"></div>
                    <div class="latest-items carousel-wrapper">
                        <header class="content-title">
                            <div class="title-bg"><h2 class="title">Latest</h2></div>
                            <p class="title-desc">Only with us you can get a new model with a discount.</p></header>
                        <div class="carousel-controls">
                            <div id="latest-items-slider-prev" class="carousel-btn carousel-btn-prev"></div>
                            <div id="latest-items-slider-next"
                                 class="carousel-btn carousel-btn-next carousel-space"></div>
                        </div>
                        <div class="latest-items-slider owl-carousel">
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item4.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item4-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$120<span
                                                    class="sub-price">.99</span></span></div>
                                    <span class="new-rect">New</span></div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="80"></div>
                                        </div>
                                        <span class="ratings-amount">4 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item1.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item1-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$60</span></div>
                                </div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="99"></div>
                                        </div>
                                        <span class="ratings-amount">4 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item9.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item9-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="old-price">$108</span> <span
                                                class="item-price">$72</span></div>
                                    <span class="discount-rect">-25%</span></div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="75"></div>
                                        </div>
                                        <span class="ratings-amount">2 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item2.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item2-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$99</span></div>
                                    <span class="new-rect">New</span></div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="40"></div>
                                        </div>
                                        <span class="ratings-amount">3 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item7.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item7-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$280</span></div>
                                </div>
                                <div class="item-meta-container">
                                    <div class="ratings-container"></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item8.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item8-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$280</span></div>
                                </div>
                                <div class="item-meta-container">
                                    <div class="ratings-container"></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="xlg-margin"></div>
                    <div class="row home-banners">
                        <div class="col-md-4 col-sm-4 col-xs-12"><a href="#"><img src="{{url('site')}}/images/middle-banner-1.jpg"
                                                                                  alt="Home Big Banner 1"
                                                                                  class="img-responsive"></a></div>
                        <div class="col-md-4 col-sm-4 col-xs-12"><a href="#"><img src="{{url('site')}}/images/middle-banner-2.jpg"
                                                                                  alt="Home Big Banner 2"
                                                                                  class="img-responsive"></a></div>
                        <div class="col-md-4 col-sm-4 col-xs-12"><a href="#"><img src="{{url('site')}}/images/middle-banner-3.jpg"
                                                                                  alt="Home Big Banner 2"
                                                                                  class="img-responsive"></a></div>
                    </div>
                    <div class="xlg-margin2x"></div>
                </div>
            </div>
        </div>
        <div id="testimonials-section" class="home-testimonials-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-md-offset-2"><h3>Testimonials <span class="small-bottom-border big"></span>
                        </h3>
                        <div class="about-us-testimonials flexslider">
                            <ul class="slides">
                                <li><span class="testimonial-title">Best Service!</span>
                                    <p>Maecenas semper aliquam massa. Praesent pharetra sem vitae nisi eleifend
                                        molestie. Aliquam molestie scelerisque ultricies. Suspendisse potenti. Lorem
                                        ipsum dolor sit amet, consectetur adipiscing elit. Vivamus tempor dictum ornare.
                                        Maecenas pellentesque nibh ac suscipit sodales. Integer quis mattis nibh.
                                        Maecenas et eleifend mauris.</p><span
                                            class="testimonial-owner">Anna Retallick,</span><span
                                            class="testimonial-date">12.02.2014</span></li>
                                <li><span class="testimonial-title">Fast Support!</span>
                                    <p>Maecenas semper aliquam massa. Praesent pharetra sem vitae nisi eleifend
                                        molestie. Aliquam molestie scelerisque ultricies. Suspendisse potenti. Lorem
                                        ipsum dolor sit amet, consectetur adipiscing elit. Vivamus tempor dictum
                                        ornare.</p><span class="testimonial-owner">Jake Retallick,</span><span
                                            class="testimonial-date">21.02.2014</span></li>
                                <li><span class="testimonial-title">Quality Design!</span>
                                    <p>Maecenas semper aliquam massa. Praesent pharetra sem vitae nisi eleifend
                                        molestie. Aliquam molestie scelerisque ultricies. Suspendisse potenti. Lorem
                                        ipsum dolor sit amet, consectetur adipiscing elit. Vivamus tempor dictum ornare.
                                        Maecenas pellentesque nibh ac suscipit sodales. Integer quis mattis nibh.
                                        Maecenas et eleifend mauris.</p><span
                                            class="testimonial-owner">Jake Retallick,</span><span
                                            class="testimonial-date">26.02.2014</span></li>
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
                    <div class="bestseller-items carousel-wrapper">
                        <header class="content-title">
                            <div class="title-bg"><h2 class="title">Bestsellers</h2></div>
                            <p class="title-desc">Special offers and biggest discounts for the most popular
                                products.</p></header>
                        <div class="carousel-controls">
                            <div id="bestseller-items-slider-prev" class="carousel-btn carousel-btn-prev"></div>
                            <div id="bestseller-items-slider-next"
                                 class="carousel-btn carousel-btn-next carousel-space"></div>
                        </div>
                        <div class="bestseller-items-slider owl-carousel">
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item4.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item4-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$120<span
                                                    class="sub-price">.99</span></span></div>
                                    <span class="new-rect">New</span></div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="80"></div>
                                        </div>
                                        <span class="ratings-amount">4 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item3.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item3-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$100</span></div>
                                </div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="50"></div>
                                        </div>
                                        <span class="ratings-amount">3 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item7.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item7-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="old-price">$108</span> <span
                                                class="item-price">$72</span></div>
                                    <span class="discount-rect">-15%</span></div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="75"></div>
                                        </div>
                                        <span class="ratings-amount">2 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item1.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item1-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$120</span></div>
                                </div>
                                <div class="item-meta-container">
                                    <div class="ratings-container">
                                        <div class="ratings">
                                            <div class="ratings-result" data-result="80"></div>
                                        </div>
                                        <span class="ratings-amount">5 Reviews</span></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item6.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item6-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$280</span></div>
                                </div>
                                <div class="item-meta-container">
                                    <div class="ratings-container"></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="item item-hover">
                                <div class="item-image-wrapper">
                                    <figure class="item-image-container"><a href="/"><img
                                                    src="{{url('site')}}/images/products/item8.jpg" alt="item1" class="item-image"> <img
                                                    src="{{url('site')}}/images/products/item8-hover.jpg" alt="item1  Hover"
                                                    class="item-image-hover"></a></figure>
                                    <div class="item-price-container"><span class="item-price">$280</span></div>
                                </div>
                                <div class="item-meta-container">
                                    <div class="ratings-container"></div>
                                    <h3 class="item-name"><a href="/">Phasellus consequat</a></h3>
                                    <div class="item-action"><a href="#" class="item-add-btn"><span
                                                    class="icon-cart-text">Add to Cart</span></a>
                                        <div class="item-action-inner"><a href="#" class="icon-button icon-like">Favourite</a>
                                            <a href="#" class="icon-button icon-compare">Checkout</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="xlg-margin"></div>
                    <div id="latestnews-slider-container" class="carousel-wrapper">
                        <header class="content-title">
                            <div class="title-bg"><h2 class="title">Latest News</h2></div>
                        </header>
                        <div class="carousel-controls">
                            <div id="latestnews-slider-prev" class="carousel-btn carousel-btn-prev"></div>
                            <div id="latestnews-slider-next"
                                 class="carousel-btn carousel-btn-next carousel-space"></div>
                        </div>
                        <div class="sm-margin"></div>
                        <div class="row">
                            <ul class="latestnews-slider owl-carousel">
                                <li><a href="single.html">
                                        <figure class="latestnews-media-container"><img src="{{url('site')}}/images/blog/post6-small.jpg"
                                                                                        alt="lats post"
                                                                                        class="img-responsive"></figure>
                                    </a>
                                    <h3><a href="single.html">35% Discount on second purchase!</a></h3>
                                    <p>Sed blandit nulla nec nunc ullamcorper tristique. Maurisadipiscing cursus ante
                                        ultricies dictum sed lobortis. Nulla iaculis auctor libero, varius adipiscing
                                        sapien bibendum vel. In placerat arcu.</p>
                                    <div class="latestnews-meta-container clearfix">
                                        <div class="pull-left"><a href="#">Read More...</a></div>
                                        <div class="pull-right">12.05.2013</div>
                                    </div>
                                </li>
                                <li><a href="single.html">
                                        <figure class="latestnews-media-container"><img src="{{url('site')}}/images/blog/post7-small.jpg"
                                                                                        alt="lats post"
                                                                                        class="img-responsive"></figure>
                                    </a>
                                    <h3><a href="single.html">New Arrivals.</a></h3>
                                    <p>Aiquam mauris libero, suscipit sed ornare ac, suscipit non felis. Fusce sit amet
                                        orci justo, a ultrices urna cursus. Suspendisse mauris nibh, tristique eget
                                        consectetur a fermentum.</p>
                                    <div class="latestnews-meta-container clearfix">
                                        <div class="pull-left"><a href="#">Read More...</a></div>
                                        <div class="pull-right">10.05.2013</div>
                                    </div>
                                </li>
                                <li><a href="single.html">
                                        <figure class="latestnews-media-container"><img src="{{url('site')}}/images/blog/post8-small.jpg"
                                                                                        alt="lats post"
                                                                                        class="img-responsive"></figure>
                                    </a>
                                    <h3><a href="#">LookBook Spring-Summer 2013</a></h3>
                                    <p>Nec interdum auctor, sem velit porttitor est, id iaculis mi elit id mi. Etiam
                                        dapibus mattis sapien, blandit molestie nunc venenatis ut. Phasellus imperdiet
                                        laciniaest, nec convallis dolor aliquet ac.</p>
                                    <div class="latestnews-meta-container clearfix">
                                        <div class="pull-left"><a href="#">Read More...</a></div>
                                        <div class="pull-right">8.05.2013</div>
                                    </div>
                                </li>
                                <li><a href="single.html">
                                        <figure class="latestnews-media-container"><img src="{{url('site')}}/images/blog/post6-small.jpg"
                                                                                        alt="lats post"
                                                                                        class="img-responsive"></figure>
                                    </a>
                                    <h3><a href="#">New jeans on sales!</a></h3>
                                    <p>Sed blandit nulla nec nunc ullamcorper tristique. Maurisadipiscing cursus ante
                                        ultricies dictum sed lobortis. Nulla iaculis auctor libero, varius adipiscing
                                        sapien bibendum vel. In placerat arcu.</p>
                                    <div class="latestnews-meta-container clearfix">
                                        <div class="pull-left"><a href="#">Read More...</a></div>
                                        <div class="pull-right">8.05.2013</div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="lg-margin2x"></div>
                    <div id="brand-slider-container" class="carousel-wrapper">
                        <header class="content-title">
                            <div class="title-bg"><h2 class="title">Manufacturers</h2></div>
                        </header>
                        <div class="carousel-controls">
                            <div id="brand-slider-prev" class="carousel-btn carousel-btn-prev"></div>
                            <div id="brand-slider-next" class="carousel-btn carousel-btn-next carousel-space"></div>
                        </div>
                        <div class="sm-margin"></div>
                        <div class="row">
                            <div class="brand-slider owl-carousel"><a href="#"><img src="{{url('site')}}/images/brands/brand-logo.png"
                                                                                    alt="Brand Logo 1"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 2"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 3"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 4"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 5"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 6"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 7"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 8"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 9"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 10"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 11"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 12"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 13"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 14"></a> <a href="#"><img
                                            src="{{url('site')}}/images/brands/brand-logo.png" alt="Brand Logo 15"></a></div>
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
        $("#tree-con").orgChart({container: $("#main-network"), interactive: true, showLevels: 3});
    </script>
    <script src="{{url('site')}}/js/jquery.orgchart.min.js"></script>

@endsection