<!DOCTYPE html><!--[if IE 8]>
<html class="ie8"><![endif]--><!--[if IE 9]>
<html class="ie9"><![endif]--><!--[if !IE]><!-->
<html><!--<![endif]-->
<head>
    <meta charset="utf-8">
    <title>@lang('lang.kian') | @yield('title')</title>
    <meta name="description" content="Kian Org For Marketing | كيان للتسويق الالكتروني">
    <meta name="keyword" content="Kian Org For Marketing">
    <!--[if IE]>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"><![endif]-->
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="{{url('site')}}/css.css?family=PT+Sans:400,700,400italic,700italic%7CPT+Gudea:400,700,400italic%7CPT+Oswald:400,700,300"
          rel="stylesheet" id="googlefont">
    <link rel="stylesheet" href="{{url('site')}}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{url('site')}}/css/font-awesome.min.css">
    <link rel="stylesheet" href="{{url('site')}}/css/prettyPhoto.css">
    <link rel="stylesheet" href="{{url('site')}}/css/colpick.css">
    <link rel="stylesheet" href="{{url('site')}}/css/owl.carousel.css">
    <link rel="stylesheet" href="{{url('site')}}/css/revslider.css">
    <link rel="stylesheet" href="{{url('site')}}/css/style.css">
    <link rel="stylesheet" href="{{url('site')}}/css/responsive.css">
    <link rel="stylesheet" href="{{url('site')}}/css/sweetalert2.css"/>
    <link rel="stylesheet" type="text/css" href="{{asset('site/css/auth.css').'?'.VERSION}}">

    <link rel="stylesheet" href="{{url('site')}}/css/custom.css">
    <link rel="icon" type="image/png" href="{{url('site')}}/images/icon.png">
    <link rel="apple-touch-icon" sizes="57x57" href="{{url('site')}}/images/icons/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="72x72" href="{{url('site')}}/images/icons/apple-icon-72x72.png">
    <script src="{{url('site')}}/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script>window.jQuery || document.write('<script src="{{url('site')}}/js/jquery-1.11.1.min.js"><\/script>');</script>
    <!--[if lt IE 9]>
    <script src="{{url('site')}}/js/html5shiv.js"></script>
    <script src="{{url('site')}}/js/respond.min.js"></script>
    <![endif]-->
    <style id="custom-style">
        @media (max-width: 767px){
            #inner-header {
                padding-top: 100px !important;
            }
        }

        .form-group {
            margin: 1rem auto;
        }
        .swal2-container {
            z-index:2050 !important;
        }
    </style>
    @yield('styles')
<!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-L4WPCKBPB5"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-L4WPCKBPB5');
    </script>
    <style>
        @keyframes lights {
            0% {
                /*Two zeros, not one !!*/
                /*[0] is equivalent to [0 50%] and will create a different animation */
                background-position:0 0;
            }
            100% {
                background-position:0 -138px;
            }
        }

        #lights {
            height:69px;
            background:url(https://i.imgur.com/BdGY6tH.png);
            animation: lights 1s infinite steps(2);
        }
    </style>
</head>
<body>

<div id="wrapper">
    @include('layouts.site.header')
    @include('layouts.site.modals.pin_verify')
    @include('layouts.site.modals.general')

    @yield('content')
    @include('layouts.site.footer')
</div>


<script src="{{url('site')}}/js/vendor/modernizr-3.6.0.min.js"></script>
<script src="{{url('site')}}/js/vendor/jquery-3.6.0.min.js"></script>
<script src="{{url('site')}}/js/vendor/jquery-migrate-3.3.0.min.js"></script>
<script src="{{url('site')}}/js/vendor/bootstrap.bundle.min.js"></script>
<script src="{{url('site')}}/js/plugins/slick.js"></script>
<script src="{{url('site')}}/js/plugins/jquery.syotimer.min.js"></script>
<script src="{{url('site')}}/js/plugins/waypoints.js"></script>
<script src="{{url('site')}}/js/plugins/wow.js"></script>
<script src="{{url('site')}}/js/plugins/perfect-scrollbar.js"></script>
<script src="{{url('site')}}/js/plugins/magnific-popup.js"></script>
<script src="{{url('site')}}/js/plugins/select2.min.js"></script>
<script src="{{url('site')}}/js/plugins/counterup.js"></script>
<script src="{{url('site')}}/js/plugins/jquery.countdown.min.js"></script>
<script src="{{url('site')}}/js/plugins/images-loaded.js"></script>
<script src="{{url('site')}}/js/plugins/isotope.js"></script>
<script src="{{url('site')}}/js/plugins/scrollup.js"></script>
<script src="{{url('site')}}/js/plugins/jquery.vticker-min.js"></script>
<script src="{{url('site')}}/js/plugins/jquery.theia.sticky.js"></script>
<script src="{{url('site')}}/js/plugins/jquery.elevatezoom.js"></script>
<script src="{{url('site')}}/node_modules/popper/popper.min.js"></script>


<script src="{{url('site')}}/js/bootstrap.min.js"></script>
<script src="{{url('site')}}/js/smoothscroll.js"></script>
<script src="{{url('site')}}/js/jquery.debouncedresize.js"></script>
<script src="{{url('site')}}/js/retina.min.js"></script>
<script src="{{url('site')}}/js/jquery.placeholder.js"></script>
<script src="{{url('site')}}/js/jquery.hoverIntent.min.js"></script>
<script src="{{url('site')}}/js/twitter/jquery.tweet.min.js"></script>
<script src="{{url('site')}}/js/jquery.flexslider-min.js"></script>
<script src="{{url('site')}}/js/owl.carousel.min.js"></script>
<script src="{{url('site')}}/js/jflickrfeed.min.js"></script>
<script src="{{url('site')}}/js/jquery.prettyPhoto.js"></script>
<script src="{{url('site')}}/js/jquery.parallax-1.1.3.js"></script>
<script src="{{url('site')}}/js/jquery.themepunch.tools.min.js"></script>
<script src="{{url('site')}}/js/jquery.themepunch.revolution.min.js"></script>
<script src="{{url('site')}}/js/sweetalert2.all.min.js"></script>
<script src="{{url('site')}}/js/colpick.js"></script>


<script src="{{url('site')}}/custom.js?v=2.35"></script>

<script>

    function loading_on() {
        Swal.fire({
            title: "{{__('lang.Processing...')}}",
            text: "{{__('lang.Please wait')}}",
            imageUrl: "/loading.gif",
            background: '#e3ebef',
            showConfirmButton: false,
            allowOutsideClick: false
        });
    }
    // $(window).bind('beforeunload',function(){
    //     loading_on();
    // });
    function select_change(parent, child, url) {
        if ($(parent).val() !== "" && $(parent).val() !== null) {
            $(child).empty();
            $.ajax({
                url: url + '?id=' + $(parent).val(),
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var out = '';
                    for (var i = 0; i < response.length; i++) {
                        out += '<option value="' + response[i]['id'] + '">' + response[i]['name_{{app()->getLocale()}}'] + ' </option>'
                    }
                    $(child).html(out);
                    $(child).change();
                }
            });
        } else {
            $(child).empty();
        }
    }

    $(document).ready(function () {


        @if(\Illuminate\Support\Facades\Auth::check())
        @if(!verify_pin_exist())
        show_pin_creation_form();
        $('#pinCode, #pinCode_confirmation').on('keyup', function () {
            if ($('#pinCode').val() != '' && $('#pinCode_confirmation').val() != '') {
                if ($('#pinCode').val() == $('#pinCode_confirmation').val()) {
                    $('#pinCode_confirmation, #pinCode').css('color', 'green');
                    $('#pinCode_submit').css('display', 'block');
                } else {
                    $('#pinCode_confirmation, #pinCode').css('color', 'red');
                    $('#pinCode_submit').css('display', 'none');
                }
            } else {
                $('#pinCode_confirmation, #pinCode').css('color', 'red');
                $('#pinCode_submit').css('display', 'none');
            }
        });
        @endif
        @endif

        @if(\Illuminate\Support\Facades\Auth::check())
        load_cart();
        notifications_reload();
        setInterval(notifications_reload, 5000);
        @endif
        $('.click_to_copy').on('click', function() {
            // finds data-clipboard-test for content p class "click"
            value = $(this).data('clipboard-text');
            // Temporary input tag to store text
            var $temp = $("<input>");
            $("body").append($temp);
            // Selects text value
            $temp.val(value).select();
            // Copies text, removes temporary tag
            document.execCommand("copy");
            $temp.remove();

        })

    });
</script>
@yield('scripts')
<script src="{{url('site')}}/js/main.js"></script>
<script src="{{url('site')}}/js/app.js"></script>

</body>
</html>