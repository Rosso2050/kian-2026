<!DOCTYPE html>
<?php $user = \Illuminate\Support\Facades\Auth::user(); ?>
@if(app()->getLocale()=='ar')
    <html lang="ar" dir="rtl">
    @else
        <html lang="en" dir="ltr">
        @endif
        <head>
            <!-- Google tag (gtag.js) -->
            <script async src="https://www.googletagmanager.com/gtag/js?id=G-L4WPCKBPB5"></script>
            <script>
                window.dataLayer = window.dataLayer || [];

                function gtag() {
                    dataLayer.push(arguments);
                }

                gtag('js', new Date());

                gtag('config', 'G-L4WPCKBPB5');
            </script>
            <meta charset="utf-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <!-- Tell the browser to be responsive to screen width -->
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <meta name="description" content="">
            <meta name="author" content="">
            <!-- Favicon icon -->
            <link rel="icon" type="image/png" sizes="16x16" href="{{url('system')}}/assets/images/logo-text.png">
            <title>KIAN SYSTEM | @yield('title')</title>
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
            <!-- This page CSS -->
            <!-- This page CSS -->


            <link rel="stylesheet" href="{{url('system')}}/css/bootstrap.min.css">
            <link rel="stylesheet"
                  href="{{url('system')}}/css/fullcalendar.min.css">
            <link rel="stylesheet" href="{{url('system')}}/css/all.css"
                  crossorigin="anonymous">
            <link href="{{asset('system/vendor/event/css/bootstrap-datetimepicker.css')}}" rel="stylesheet">
            <link href="{{asset('system/vendor/event/css/custom.css')}}" rel="stylesheet">
            {{--            <link href="{{url('system')}}/assets/node_modules/morrisjs/morris.css" rel="stylesheet">--}}
            <!-- Custom CSS -->
            <link href="{{url('system')}}/assets/node_modules/select2/dist/css/select2.min.css" rel="stylesheet"
                  type="text/css"/>

            <link href="{{url('system/'.app()->getLocale())}}/dist/css/style.min.css?v=1.02" rel="stylesheet">
            <link href="{{url('system/'.app()->getLocale())}}/dist/css/pages/dashboard4.css" rel="stylesheet">
            {{--            <link rel="stylesheet" href="{{url('css/sweetalert2.min.css')}}">--}}

            <link rel="stylesheet" href="{{url('system/css/custom.css')}}?v=3.2">

            <link rel="stylesheet"
                  href="{{url('system/css/sweetalert2.css')}}"/>


            <link href="{{asset('site/css/jquery.orgchart.css')}}?v={{VERSION}}" media="all" rel="stylesheet"
                  type="text/css"/>
            <!-- Dashboard 1 Page CSS -->
            <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
            <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
            <!--[if lt IE 9]>
            <script src="{{url('system/js')}}/html5shiv.js"></script>
            <script src="{{url('system/js')}}/respond.min.js"></script>

            <![endif]-->
            <style>
                .btn-secondary {
                    background-color: #8f9700;
                }
                .swal2-container {
                    z-index: 2015 !important;
                }

                .floating_unplanned {
                    position: fixed;
                    top: 50%;
                    @if(app()->getLocale()=='ar')
                                          left: -5px;
                    @else
                                          right: -5px;
                    @endif
                                          opacity: 0.5;
                }

                .floating_unplanned:hover {
                    position: fixed;
                    top: 50%;
                    @if(app()->getLocale()=='ar')
                                          left: -5px;
                    @else
                                          right: -5px;
                    @endif
                                          opacity: 1;
                }

                .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter {
                    display: none;
                }

                .select2-dropdown {
                    z-index: 3001 !important;
                }

                .modal-backdrop {
                    z-index: 1000 !important;
                }

                /* Light preloader polish */
                .preloader {
                    background: linear-gradient(160deg, #0b2744, #0f9ea8) !important;
                }
                .loader__label {
                    color: #fff !important;
                    font-weight: 700;
                    letter-spacing: .04em;
                }
            </style>
            @yield('styles')

        </head>
        <?php
        $user = \App\Entities\User::find(\Illuminate\Support\Facades\Auth::id());

        ?>
        <body class="skin-default fixed-layout mini-sidebar">
        @include('layouts.system.modals.general_modal')
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <div class="preloader">
            <div class="loader">
                <div class="loader__figure"></div>
                <p class="loader__label">KIAN System <?= date('Y') ?></p>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Main wrapper - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <div id="main-wrapper">
            <a data-toggle="modal" data-target="#file_preview"
               id="file_preview_btn"
               style="visibility: hidden"></a>
            <div class="modal none-border" id="file_preview" style="z-index: 99999">
                <div class="modal-dialog" style="max-width: 100%;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">
                                <strong id="file_preview_title"></strong>
                            </h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                        <div class="modal-body" id="file_preview_body"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-warning waves-effect" data-dismiss="modal">Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- ============================================================== -->
            <!-- Topbar header - style you can find in pages.scss -->
            <!-- ============================================================== -->
            <header class="topbar">
                <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <div class="navbar-header">
                        <a class="navbar-brand" href="{{route('home')}}">
                            <!-- Logo icon --><b>
                                <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                                <!-- Dark Logo icon -->
                                <img src="{{url('system')}}/assets/images/logo-icon.png" alt="homepage"
                                     class="dark-logo-icon"
                                     style="max-width: 150px;height: 60px;"/>
                                <!-- Light Logo icon -->
                                <img src="{{url('system')}}/assets/images/logo-light-icon.png" alt="homepage"
                                     class="light-logo"/>
                            </b>
                            <!--End Logo icon -->
                            <!-- Logo text --><span>
                         <!-- dark Logo text -->
                         <img src="{{url('system')}}/assets/images/logo-text.png" alt="homepage" class="dark-logo"
                              style="max-width: 150px;height: 55px;"/>
                                <!-- Light Logo text -->
                         <img src="{{url('system')}}/assets/images/logo-light-text.png" class="light-logo"
                              alt="homepage"/></span> </a>
                    </div>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    @if($user->username!='SabicIt_team')
                        <div class="navbar-collapse">
                            <!-- ============================================================== -->
                            <!-- toggle and nav items -->
                            <!-- ============================================================== -->
                            <ul class="navbar-nav mr-auto">
                                <!-- This is  -->
                                <li class="nav-item"><a
                                        class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark"
                                        href="javascript:void(0)"><i class="ti-menu"></i></a></li>
                                <li class="nav-item"><a
                                        class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark"
                                        href="javascript:void(0)"><i class="icon-menu"></i></a></li>
                                <!-- ============================================================== -->
                                <!-- Search -->
                                <!-- ============================================================== -->
                                {{--                    <li class="nav-item">--}}
                                {{--                        <form class="app-search d-none d-md-block d-lg-block">--}}
                                {{--                            <input type="text" class="form-control" placeholder="Search & enter">--}}
                                {{--                        </form>--}}
                                {{--                    </li>--}}
                            </ul>
                            <!-- ============================================================== -->
                            <!-- User profile and search -->
                            <!-- ============================================================== -->
                            <ul class="navbar-nav my-lg-0">

                                <li class="nav-item dropdown">
                                    <a href="{{app()->getLocale()=='ar'?LaravelLocalization::getLocalizedURL('en'):LaravelLocalization::getLocalizedURL('ar')}}"
                                       class="nav-link dropdown-toggle waves-effect waves-dark">{{app()->getLocale()=='ar'?'English':'العربية'}}</a>
                                </li>
                            </ul>
                        </div>
                    @endif
                </nav>
            </header>
            <!-- ============================================================== -->
            <!-- End Topbar header -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Left Sidebar - style you can find in sidebar.scss  -->
            <!-- ============================================================== -->
            <aside class="left-sidebar">
                <!-- Sidebar scroll-->
                <div class="scroll-sidebar">
                    <!-- User Profile-->
                    <div class="user-profile">
                        <div class="user-pro-body">
                            <div>
                                <img src="{{url('system')}}/assets/images/users/2.jpg" alt="user-img"
                                     class="img-circle">
                            </div>
                            <div class="dropdown">
                                <a href="javascript:void(0)" class="dropdown-toggle u-dropdown link hide-menu"
                                   data-toggle="dropdown" role="button" aria-haspopup="true"
                                   aria-expanded="false">{{$user->fullname}}

                                </a>

                                <div class="dropdown-menu animated flipInY">

                                    <a href="{{url('users/password/change')}}" class="dropdown-item">
                                        <i class="fa fa-shield-alt"></i> {{ __('lang.Change Password') }}</a>

                                    <a href="{{url('logout')}}" class="dropdown-item">
                                        <i class="fa fa-power-off"></i> {{ __('lang.logout') }}</a>
                                    <!-- text-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Sidebar navigation-->
                    <nav class="sidebar-nav">
                        @include('layouts.system.partials.sidebar_menu')
                    </nav>

                </div>

            </aside>

            <div class="page-wrapper">
                <div class="container-fluid">
                    @yield('content')
                </div>

            </div>

            <footer class="footer">
                KIAN System © <?= date('Y') ?>
            </footer>

        </div>

        {{--<script src="{{url('system')}}/assets/node_modules/jquery/jquery-3.2.1.min.js"></script>--}}
        <script src="{{url('system/js')}}/jquery.min.js"></script>

        <!-- Bootstrap popper Core JavaScript -->
        <script src="{{url('system')}}/assets/node_modules/popper/popper.min.js"></script>
        <script src="{{url('system')}}/assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
        <!-- slimscrollbar scrollbar JavaScript -->

        <script src="{{url('system')}}/dist/js/perfect-scrollbar.jquery.min.js"></script>
        <!--Wave Effects -->
        <script src="{{url('system')}}/dist/js/waves.js"></script>
        <!--Menu sidebar -->
        <script src="{{url('system')}}/dist/js/sidebarmenu.js"></script>
        <!--Custom JavaScript -->
        <script src="{{url('system')}}/dist/js/custom.min.js?v=58"></script>
        <!-- ============================================================== -->
        <!-- This page plugins -->
        <!-- ============================================================== -->
        <!--morris JavaScript -->
        <script src="{{url('system')}}/assets/node_modules/raphael/raphael-min.js"></script>
        <script src="{{url('system')}}/assets/node_modules/morrisjs/morris.min.js"></script>
        <script src="{{url('system')}}/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js"></script>
        <!-- Popup message jquery -->
        <script src="{{url('system')}}/assets/node_modules/toast-master/js/jquery.toast.js"></script>
        <!-- Chart JS -->
        <script src="{{url('system')}}/assets/node_modules/toast-master/js/jquery.toast.js"></script>
        <script src="{{url('system')}}/assets/node_modules/select2/dist/js/select2.full.min.js"></script>


        <script src="{{url('system')}}/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
        {{--<script src="{{url('js/sweetalert2.min.js')}}"></script>--}}
        <script src="{{url('system')}}/js/sweetalert2.all.min.js"></script>

        <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>

        <script src="{{url('system')}}/js/Chart.bundle.js"></script>
        <!-- start - This is for export functionality only -->
        {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>--}}
        {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>--}}
        {{--<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>--}}

        <!-- end - This is for export functionality only -->
        <script src="//cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

        <script src="{{url('system')}}/js/custom.js?v=2.42"></script>
        <script src="{{url('system')}}/js/utils.js"></script>
        <script src="{{url('system')}}/js/custom_system.js?v=2.42"></script>


        <script type="text/javascript" src="{{asset('site/js/jquery.orgchart.min.js')}}?v=<?= VERSION ?>"></script>


        <script>
            $(document).ready(function () {
                // hide_menu();
                //
                //
                // fetchdata();
                // setInterval(fetchdata, 15000);

            });

            function loading_off() {
                if (typeof Swal !== 'undefined') {
                    Swal.close();
                }
            }

            function loading_on(customTitle, customText) {
                var isAr = $('html').attr('lang') === 'ar' || $('html').attr('dir') === 'rtl' || !$('html').attr('lang');
                var defaultTitle = isAr ? 'جاري المعالجة...' : 'Processing...';
                var defaultText = isAr ? 'يرجى الانتظار لحظات، جاري تنفيذ طلبك' : 'Please wait a moment, processing your request...';

                var finalTitle = (typeof customTitle === 'string' && customTitle.trim().length > 0) ? customTitle : defaultTitle;
                var finalText = (typeof customText === 'string' && customText.trim().length > 0) ? customText : defaultText;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        html: `
                            <div class="kian-loading-card">
                                <div class="kian-loader-orbit">
                                    <div class="kian-loader-ring"></div>
                                    <div class="kian-loader-ring-inner"></div>
                                    <div class="kian-loader-core">
                                        <img src="/site/images/icon.png" alt="KIAN" onerror="this.onerror=null; this.src='/site/images/logo5.png';">
                                    </div>
                                </div>
                                <h4 class="kian-loading-title">${finalTitle}</h4>
                                <p class="kian-loading-text">${finalText}</p>
                                <div class="kian-loader-progress">
                                    <div class="kian-loader-progress-bar"></div>
                                </div>
                            </div>
                        `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        background: 'transparent',
                        backdrop: 'rgba(8, 11, 20, 0.72)',
                        customClass: {
                            popup: 'kian-swal-loading-popup',
                            container: 'kian-swal-loading-container'
                        }
                    });
                }
            }

            $(window).on('load pageshow', function () {
                loading_off();
            });

            $(window).bind('beforeunload', function () {
                loading_on();
            });
        </script>
        @yield('scripts')
        </body>

        </html>
