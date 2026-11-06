<footer id="footer">

    <div id="inner-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-4 col-xs-12 widget"><h3>@lang('lang.categories')</h3>
                    <ul class="links">
                        <?php $cats=\App\Entities\Category::where('status',1)->whereHas('products')->get(['id','name']); ?>
                        @foreach($cats as $cat)
                            <li><a href="{{route('category.show',$cat['id'])}}" >{{getDataOfLang($cat['name'])}}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 widget"><h3>@lang('lang.Important Links')</h3>
                    <ul class="links">
                        <li><a href="{{route('about')}}">@lang('lang.About Us')</a></li>
                        <li><a href="{{route('followers.create')}}">@lang('lang.Start Business')</a></li>
                        <li><a href="{{route('contact')}}">@lang('lang.Contact Us')</a></li>
                        <li><a href="mailto:info@kianorg.com">info@kianorg.com</a></li>

                    </ul>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12 text-center">
                    <h3 title="KIAN Ltd"><img title="KIAN Ltd" src="{{url('site/images/logo-white.png')}}" style="width: 200px"></h3>

                </div>

            </div>
        </div>
    </div>

    <div id="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-md-7 col-sm-7 col-xs-12 footer-social-links-container">
                    <ul class="social-links clearfix">
                        <li><a href="https://www.facebook.com/kian.organization1" ><i style="font-size: 40px" class="fa fa-facebook"></i> </a></li>
                        <li><a href="#" ><i style="font-size: 40px" class="fa fa-instagram"></i> </a></li>
                        <li><a href="#" ><i style="font-size: 40px" class="fa fa-youtube"></i> </a></li>



                    </ul>
                </div>

                <div class="col-md-5 col-sm-5 col-xs-12 footer-text-container"><p>&copy; <?= date('Y') ?> Powered by KIAN &trade;.
                        All Rights Reserved.</p>
                    <a href="#" id="scroll-top" title="Scroll to Top"><i class="fa fa-angle-up"></i></a>

                </div>
            </div>
        </div>
    </div>
</footer>