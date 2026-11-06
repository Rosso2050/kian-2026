<style>
    .point {
        font-size: 12px;
        opacity: 1;
        width: 20px;
        text-align: center;
        color: white;
        height: 20px;
        -webkit-border-radius: 30px;
        -moz-border-radius: 30px;
        border-radius: 30px;
        background-color: #d90000;
        position: absolute;
        right: 17px;
        top: -5px;
    }

    .close {
        float: right;
        font-size: 25px;
        font-weight: 700;
        line-height: 1;
        color: #000;
        text-shadow: 0 1px 0 #fff;
        opacity: 1;
        filter: alpha(opacity=20);
    }
</style>
<header id="header" class="header5">
    <div id="header-top">
        <div class="container">
            <div class="row">
                <?php $test_user = \Illuminate\Support\Facades\Auth::user();?>

                <div class="col-md-12"
                        {{--id="lights"--}}
                >
                    <?php $user = \Illuminate\Support\Facades\Auth::user() ?>
                    <div class="header-top-left">
                        <div class="dropdown">
                            <a href="javascript:void(0)" style="background-color: transparent"
                               class="btn btn-dark dropdown-toggle u-dropdown link hide-menu" data-toggle="dropdown"
                               role="button" aria-haspopup="true" aria-expanded="false">
                                مصر
                            </a>

                            <div class="dropdown-menu animated flipInY" style="will-change: transform;">
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" >
                                    <img width="20px" src="{{url('site/images/sa.svg')}}">
                                    السعودية
                                </a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/ae.svg')}}">الامارات </a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/tn.svg')}}"> تونس</a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/ma.svg')}}"> المغرب</a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/ly.svg')}}">ليبيا </a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/jo.svg')}}"> الأردن</a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/gb.svg')}}">انجلترا </a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/us.svg')}}"> الولايات المتحدة</a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/fr.svg')}}"> فرنسا</a>
                                <a style="text-align: right !important; direction: rtl;" class=" dropdown-item  text-dark text-center" href="javascript:void(0)" ><img width="20px"
                                                                                 src="{{url('site/images/it.svg')}}"> ايطاليا</a>
                            </div>
                        </div>
                        <ul id="top-links" class="clearfix">

                            @if(\Illuminate\Support\Facades\Auth::check())
                                <li><a style="color: yellow;" href="javascript:void(0)"
                                       onclick="show_notifications_area()">
                                        <i class="fa fa-bell" style="font-size: 25px;"></i>
                                        <div id="flashing_area" class="notify">
                                            <span class="heartbit"></span>
                                            <span class="point" id="count_area"></span></div>
                                    </a>
                                </li>
                                <li><a href="{{route('site.bank')}}" title="My Wishlist"><span
                                                class="fa fa-money"></span><span
                                                class="hide-for-xs"> @lang('lang.bank')</span></a></li>

                                <li><a href="{{route('auth.network.tree')}}" title="My Account"><span
                                                class="fa fa-users"></span><span
                                                class="hide-for-xs"> @lang('lang.my_team')</span></a></li>

                                <li><a href="{{route('cart.products.list')}}" title="@lang('lang.cart')"><span
                                                class="fa fa-shopping-cart"></span><span
                                                class="hide-for-xs"> @lang('lang.cart')</span></a></li>

                            @endif
                            @if(app()->getLocale()=='en')
                                <li><a href="{{LaravelLocalization::getLocalizedURL('ar')}}" class="text-white "
                                       style="vertical-align: sub"> العربية <img width="20px"
                                                                                 src="{{url('site/images/ar.svg')}}"></a>
                                </li>
                            @else
                                <li><a href="{{LaravelLocalization::getLocalizedURL('en')}}" class="text-white "
                                       style="vertical-align: sub"> English <img width="20px"
                                                                                 src="{{url('site/images/en.svg')}}"></a>
                                </li>
                            @endif


                        </ul>

                    </div>
                    <div class="header-top-right">


                        @if(!is_null($user))
                            <div class="dropdown">
                                <a href="javascript:void(0)" style="background-color: transparent"
                                   class="btn btn-dark dropdown-toggle u-dropdown link hide-menu" data-toggle="dropdown"
                                   role="button" aria-haspopup="true" aria-expanded="false">
                                    {{mb_strtoupper(\Illuminate\Support\Str::limit($user->fullname,10,'..'))}}
                                </a>

                                <div class="dropdown-menu animated flipInY" style="will-change: transform;">
                                    <a class="click_to_copy dropdown-item bg-warning text-dark text-center"
                                       data-clipboard-text="<?= mb_strtoupper($user->ref_id) ?>"
                                       href="javascript:void(0)" id="ref_id"><?= $user->ref_id ?></a>

                                    @if($user->type==3)
                                        <a class="dropdown-item bg-dark text-white"
                                           href="{{route('admin.dashboard')}}"><i
                                                    class="fa fa-shield"></i> @lang('lang.super_admin')</a>
                                        <a class="dropdown-item bg-dark text-white"
                                           href="{{route('admin.deposits')}}"><i
                                                    class="fa fa-cog"></i> @lang('lang.leaders_ec')</a>
                                        <a class="dropdown-item bg-dark text-white"
                                           href="{{route('admin.reports.weekly')}}"><i
                                                    class="fa fa-adjust"></i> @lang('lang.Weekly Report')</a>
                                    @endif


                                    {{--                                    @if($user->balance('cv') > 0 || $user->primaryNode->active > 0)--}}
                                    <a class="dropdown-item" href="{{route('site.user.dashboard')}}"><i
                                                class="fa fa-cog"></i> @lang('lang.account_admin')</a>
                                    <a class="dropdown-item"
                                       href="{{route('auth.network.tree')}}"><i
                                                class="fa fa-users"></i> @lang('lang.my_team')</a>
                                    <a class="dropdown-item"
                                       href="{{route('user.followers.user_list')}}"><i
                                                class="fa fa-envelope"></i> @lang('lang.followers')</a>
                                    <a class="dropdown-item" href="{{route('site.ranks')}}"><i
                                                class="fa fa-star"></i> @lang('lang.rank')</a>
                                    {{--@endif--}}
                                    <a class="dropdown-item" href="{{route('site.bank')}}"><i
                                                class="fa fa-bank"></i> @lang('lang.bank')</a>
                                    <a class="dropdown-item"
                                       href="{{route('site.deposits')}}"><i
                                                class="fa fa-money"></i> @lang('lang.deposits')</a>
                                    <a class="dropdown-item"
                                       href="{{route('site.messages')}}"><i
                                                class="fa fa-envelope"></i> @lang('lang.messages')</a>
                                    <a class="dropdown-item" href="{{route('site.checks')}}"><i
                                                class="fa fa-ticket"></i> @lang('lang.checks')</a>

                                    <a class="dropdown-item" href="{{route('site.orders')}}"><i
                                                class="fa fa-shopping-cart"></i> @lang('lang.my_orders')</a>
                                    <a class="dropdown-item" href="{{route('site.coupons')}}"><i
                                                class="fa fa-ticket"></i> @lang('lang.coupons')</a>
                                    <a class="dropdown-item" href="{{route('site.profile')}}"><i
                                                class="fa fa-user"></i> @lang('lang.profile')</a>

                                    <a class="dropdown-item" href="{{route('site.user.medical_cards')}}"><i
                                                class="fa fa-credit-card"></i> @lang('lang.medical_card')</a>
                                    <a class="dropdown-item" href="{{route('site.user.user_courses')}}"><i
                                                class="fa fa-edit"></i> @lang('lang.courses')</a>

                                    <a class="dropdown-item" href="{{url('logout')}}"><i
                                                class="fa fa-sign-out"></i> @lang('lang.logout')</a>
                                </div>
                            </div>
                        @else
                            <div class="header-text-container pull-left">
                                <p class="header-link">
                                    <a style="color: lightgrey !important;" class="text-white"
                                       href="{{route('login')}}"> <i
                                                class="fa fa-sign-in"></i> @lang('lang.login')</a>
                                    &nbsp;
                                    <a style="color: lightgrey !important;" class="text-white"
                                       href="{{route('register')}}"> <i
                                                class="fa fa-check-square"></i> @lang('lang.SignUp') </a>
                                </p>
                            </div>
                        @endif


                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $content = \App\Entities\SiteContent::find(1); ?>
    @if(!is_null($content) && !is_null($content->logo_video))
        <div id="inner-header"
             style="height: 150px;background-size: cover;background-position: center;background-color:black;background-image: url({{url('/content/'.$content->logo_video)}})">
            @else
                <div id="inner-header">
                    @endif


                    <div class="container">
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12 logo-container"><h1 class="logo clearfix">
                                    @if(is_null($content) || is_null($content->logo_video))
                                        <a href="{{route('home')}}" title="Kian"><img
                                                    src="{{url('site')}}/images/logo5.png"
                                                    alt="KIAN"
                                                    style="width: 150px;"></a>
                                    @endif
                                </h1>
                            </div>
                            <div class="col-md-12 col-sm-12 col-xs-12 header-inner-right">
                                @csrf
                                <div class="dropdown-cart-menu-container pull-right">
                                    <div class="btn-group dropdown-cart"><span class="cart-menu-icon"><i
                                                    class="fa fa-shopping-cart"></i></span>
                                        <button type="button" class="btn btn-custom dropdown-toggle"
                                                data-toggle="dropdown">@lang('lang.my_cart')</button>
                                        <div class="dropdown-menu dropdown-cart-menu pull-right clearfix" role="menu"><p
                                                    class="dropdown-cart-description">Recently added item(s).</p>
                                            <ul class="dropdown-cart-product-list">

                                            </ul>
                                            <ul class="dropdown-cart-total">

                                                <li><span class="dropdown-cart-total-title">@lang('lang.total') :</span>0
                                                </li>
                                            </ul>
                                            <div class="dropdown-cart-action"><p><a href="#"
                                                                                    class="btn btn-custom-2 btn-block">Cart</a>
                                                </p>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="main-nav-container">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12 clearfix">
                                    <nav id="main-nav">
                                        <div id="responsive-nav">
                                            <div id="responsive-nav-button">Menu <span
                                                        id="responsive-nav-button-icon"></span>
                                            </div>
                                        </div>
                                        <ul class="menu clearfix">
                                            <li><a class="active" href="{{route('home')}}">@lang('lang.home')</a>
                                            </li>
                                            <li><a href="{{route('about')}}">@lang('lang.About Us')</a></li>
                                            <li class="mega-menu-container"><a href="#">@lang('lang.shop')</a>
                                                <div class="mega-menu clearfix">
                                                    <?php
                                                    $cats = \App\Entities\Category::where('status', 1)->whereHas('products')->get(['id', 'name']);
                                                    if (!\Illuminate\Support\Facades\Auth::check()) {
                                                        $cats = $cats->where('id', '!=', 8);
                                                    }
                                                    ?>
                                                    <div class="col-5"><a class="btn-sm btn-dark text-white"
                                                                          href="https://medical-card.kianorg.com/">@lang('lang.medical_card')</a>
                                                        <ul class=" ">

                                                        </ul>
                                                    </div>
                                                    @foreach($cats as $cat)

                                                        <div class="col-5"><a class="text-dark"
                                                                              href="{{route('category.show',$cat['id'])}}">{{getDataOfLang($cat['name'])}}</a>
                                                            <ul class=" ">

                                                            </ul>
                                                        </div>

                                                    @endforeach

                                                </div>
                                            </li>


                                            <li><a href="{{route('followers.create')}}">@lang('lang.followers')</a></li>
                                            <li><a href="{{route('contact')}}">@lang('lang.Contact Us')</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if(\Illuminate\Support\Facades\Auth::check())
                    <br>
                    <?php $remain = pc_expire_remain($user);?>
                    @if($remain!=0)
                        {!! $remain !!}
                    @endif
                @endif
        </div>
</header>