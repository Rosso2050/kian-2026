@extends('layouts.site.master')

@section('title',__('lang.signup'))
@section('styles')
    <link href="{{asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <style>
        .input-icon { float: left; }
        #pdf_container { background: var(--kian-surface-soft, #ccc); text-align: center; display: none; padding: 12px; border-radius: 8px; margin-bottom: 20px; overflow: auto; }

        /* KIAN Registration Modern Styling */
        #content {
            padding: 30px 0 60px;
            background: var(--kian-bg);
            min-height: 80vh;
        }
        .content-title .title {
            font-size: 28px;
            font-weight: 800;
            color: var(--kian-text-primary);
            text-align: center;
            margin-bottom: 8px;
        }
        .content-title .title-desc {
            text-align: center;
            color: var(--kian-text-muted);
            margin-bottom: 24px;
        }
        .content-title .title-desc a {
            color: var(--kian-accent-gold);
            font-weight: 700;
        }

        #register-form {
            background: var(--kian-surface);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-lg);
            padding: 32px 24px;
            box-shadow: var(--kian-shadow-sm);
            margin-bottom: 40px;
        }
        .sub-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--kian-text-primary);
            border-bottom: 2px solid var(--kian-accent-gold);
            padding-bottom: 8px;
            margin: 24px 0 18px;
            text-transform: uppercase;
        }
        .input-group {
            margin-bottom: 16px;
            border-radius: var(--kian-radius-md);
            overflow: hidden;
            border: 1px solid var(--kian-border);
            display: flex;
            align-items: stretch;
            width: 100%;
        }
        .input-group-addon {
            background: var(--kian-surface-soft);
            border: none;
            color: var(--kian-text-secondary);
            font-weight: 600;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0 14px;
            min-width: 130px;
            border-inline-end: 1px solid var(--kian-border);
        }
        .input-group .form-control {
            border: none;
            background: var(--kian-surface);
            color: var(--kian-text-primary);
            height: 46px;
            box-shadow: none;
            padding: 0 14px;
        }
        .input-group .form-control:focus {
            background: var(--kian-surface);
            box-shadow: inset 0 0 0 1px var(--kian-accent-gold);
        }

        /* Dark Mode overrides for select2 and text */
        html[data-theme="dark"] .select2-container--default .select2-selection--single {
            background-color: var(--kian-surface-soft) !important;
            border-color: var(--kian-border) !important;
            color: var(--kian-text-primary) !important;
        }
        html[data-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--kian-text-primary) !important;
        }
        html[data-theme="dark"] .select2-dropdown {
            background-color: var(--kian-surface) !important;
            border-color: var(--kian-border) !important;
            color: var(--kian-text-primary) !important;
        }
        html[data-theme="dark"] .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: var(--kian-accent-teal) !important;
            color: #fff !important;
        }
    </style>
@endsection
@section('content')
    @include('layouts.site.modals.terms')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="#">@lang('lang.Home')</a></li>
                    <li class="active">@lang('lang.SignUp')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            @include('layouts.system.alert')
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <input class="btn btn-info btn-block" type="button" id="btnPreview" value="@lang('lang.please read contract carefully')" onclick="LoadPdfFromUrl('{{url("contract.pdf")}}')" />
                    <hr />
                    <div id="pdf_container"></div>
                </div>
            </div>
            <div class="row">

                <div class="col-lg-3 col-md-3 col-sm-3 hidden-xs"></div>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <header class="content-title"><h1 class="title">@lang('lang.SignUp')</h1>
                        <p class="title-desc">@lang('lang.If you already have an account, please login at') <a
                                class="text-dark"    href="{{route('login')}}">@lang('lang.login')</a>.
                        </p></header>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3 hidden-xs"></div>
            </div>
            <form action="{{route('register_store')}}" method="post" id="register-form" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-2 hidden-xs"></div>
                    <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                        <div class="input-group"><span class="input-group-addon">
                                        <span class="input-icon input-icon-user"></span>
                                        <span class="input-text">@lang('lang.referral_ir') *</span></span>
                            <select style="height: 100%" type="text" name="referrer_id" id="search_tree" autocomplete="new-password" required="" class="form-control input-lg"></select>

                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 hidden-xs"></div>
                </div>
                <div id="register_step_2">
                    <div class="row">
                        <div class="col-lg-2 col-md-2 col-sm-2 hidden-xs"></div>
                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                            <h4 class="text-danger text-center">@lang('lang.please Type Mobile and NID By English Numbers ...')</h4>
                            <fieldset>
                                <h2 class="sub-title">@lang('lang.YOUR PERSONAL DETAILS')</h2>
                                <h4 class="text-success text-center">@lang('lang.after enter mobile Number Press Verify to receive SMS OTP and enter it in OTP field')
                                <br>
                                    <strong class="text-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512">
                                            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
                                        </svg>
                                        @lang('lang.Please Write Whatsapp Mobile Number')
                                        <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512">
                                            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
                                        </svg>
                                    </strong>
                                    <br>
                                </h4>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="">
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512">
                                                <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"></path>
                                            </svg>
                                                </span>
                                                <span class="input-text">@lang('lang.mobile') *</span>
                                            </span>
                                    <input placeholder="@lang('lang.Please Write Whatsapp Mobile Number')" type="tel" min="11" max="11" value="{{old('mobile')}}" name="mobile" id="mobile"  required="" class="form-control input-lg">
                                </div>
                                <a onclick="send_mobile_verify()" class="btn btn-block btn-danger">@lang('lang.send OTP Code')</a>
                                <br>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-email"></span>
                                                <span class="input-text">@lang('lang.OTP Code') *</span>
                                            </span>
                                    <input type="number" name="mobile_otp" id="mobile_otp" required="" minlength="5" class="form-control input-lg">
                                </div>
                                <hr>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.fullname') *</span>
                                            </span>
                                    <input type="text" value="{{old('fullname')}}" name="fullname" id="fullname"  required="" class="form-control input-lg">
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.photo') *</span>
                                            </span>
                                    <input type="file" name="photo" id="photo"  required="" class="form-control input-lg">
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-subject"></span>
                                                <span class="input-text">@lang('lang.nid_front') *</span>
                                            </span>
                                    <input type="file" name="nid_front" id="nid_front"  required="" class="form-control input-lg">
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-subject"></span>
                                                <span class="input-text">@lang('lang.nid_back') *</span>
                                            </span>
                                    <input type="file" name="nid_back" id="nid_back"  required="" class="form-control input-lg">
                                </div>

                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-email"></span>
                                                <span class="input-text">@lang('lang.email') *</span>
                                            </span>
                                    <input type="email" name="email" value="{{old('email')}}" id="email" maxlength="100"  required="" class="form-control input-lg">
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-subject"></span>
                                                <span class="input-text">@lang('lang.national_id') *</span>
                                            </span>
                                    <input type="text" name="national_id" value="{{old('national_id')}}" id="national_id" required="" class="form-control input-lg">
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.gender') *</span>
                                            </span>
                                    <select required="" name="gender" id="gender" class="form-control input-lg">
                                        @foreach(GENDERS as $i=>$team)
                                            <option {{old('gender')==$i?'selected':''}} value="{{$i}}">{{$team[app()->getLocale()]}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.heir_name') *</span>
                                            </span>
                                    <input type="text" required="" value="{{old('heir_name')}}" class="form-control input-lg" name="heir_name" id="heir_name" >
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.heir_relation') *</span>
                                            </span>
                                    <select required="" class="form-control input-lg" name="heir_relationship" id="heir_relationship">
                                        <option value=""> - -</option>
                                        @foreach(RELATIONS as $i=>$item)
                                            <option value="{{$i}}" {{old('heir_relationship')==$i?'selected':''}}>{{$item[app()->getLocale()]}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-user"></span>
                                                <span class="input-text">@lang('lang.team') *</span>
                                            </span>
                                    <select required="" class="form-control input-lg" name="team_id" id="team_id">
                                        <option value=""> - -</option>
                                        @foreach(\App\Entities\Team::where('status',1)->get() as $team)
                                            <option {{old('team_id')==$team->id?'selected':''}} value="{{$team->id}}">{{$team->title}}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </fieldset>
                            <fieldset>
                                <h2 class="sub-title">@lang('lang.address')</h2>

                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-country"></span>
                                                <span class="input-text">@lang('lang.country') *</span>
                                            </span>
                                    <select onchange="select_change('#country_id', '#city_id', '{{route('get_cities')}}')" name="country_id" id="country_id" required="" class="form-control input-lg">
                                        @foreach(\App\Entities\Country::all() as $item)
                                            <option value="{{$item->id}}" {{$item->id==59?'selected':''}}>{{$item['name_'.app()->getLocale()] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-city"></span>
                                                <span class="input-text">@lang('lang.city') *</span>
                                            </span>
                                    <select required="" class="form-control input-lg" name="city_id" id="city_id">
                                        <option value=""> - -</option>
                                        @foreach(\App\Entities\City::where('country_id',59)->get() as $item)
                                            <option {{$item->id==3934?'selected':''}} value="{{$item->id}}">{{$item['name_'.app()->getLocale()] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="input-group">
                                            <span class="input-group-addon">
                                                <span class="input-icon input-icon-address"></span>
                                                <span class="input-text">@lang('lang.address') *</span>
                                            </span>
                                    <input type="text" value="{{old('address')}}" name="address" id="address" required=""
                                           class="form-control input-lg">
                                </div>
                            </fieldset>
                            <fieldset><h2 class="sub-title">YOUR PASSWORD <span toggle="#password-field" class="fa fa-fw fa-eye field_icon toggle-password"></span></h2>
                                <div class="input-group"><span class="input-group-addon"><span
                                                class="input-icon input-icon-password"></span><span
                                                class="input-text">Password*


                                        </span></span>
                                    <input type="password" name="password" id="password"
                                            required=""
                                            class="form-control input-lg"
                                            placeholder="Your Password">
                                </div>
                                <div class="input-group"><span class="input-group-addon"><span
                                                class="input-icon input-icon-password"></span><span
                                                class="input-text">Password*</span></span> <input
                                            type="password"  name="password_confirmation" id="password_confirmation"
                                            required=""
                                            class="form-control input-lg"
                                            placeholder="Your Password">
                                </div>
                            </fieldset>
                            <fieldset class="half-margin">
                                <div class="input-group custom-checkbox"><input required type="checkbox"> <span
                                            class="checbox-container"><i
                                                class="fa fa-check"></i></span> @lang('lang.I have reed and agree to the')
                                    .
                                </div>
                            </fieldset>
                            <input type="submit" value="@lang('lang.SignUp')"
                                   class="btn btn-custom-2 btn-block md-margin">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 hidden-xs"></div>
                    </div>
                </div>

            </form>

        </div>
        </div>
    </section>

@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>

    <script>
        $('#terms_modal').modal('show');

        $("#search_tree").select2({
        ajax: {
            url: '/api/network/general/lookup',
            type: "get",
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    searchTerm: params.term
                };
            },
            processResults: function (response) {
                return {
                    results: response
                };
            },
            cache: true
        }, search: true,
        minimumInputLength: 4,
        placeholder: 'select IR'
    });


</script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf_viewer.min.css" rel="stylesheet" type="text/css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script type="text/javascript">
        var pdfjsLib = window['pdfjs-dist/build/pdf'];
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
        var pdfDoc = null;
        var scale = 1; //Set Scale for Zoom.
        var resolution = IsMobile() ? 1.5 : 1; //Set Resolution as per Desktop and Mobile.
        function LoadPdfFromUrl(url) {
            //Read PDF from URL.
            pdfjsLib.getDocument(url).promise.then(function (pdfDoc_) {
                pdfDoc = pdfDoc_;

                //Reference the Container DIV.
                var pdf_container = document.getElementById("pdf_container");
                pdf_container.style.display = "block";
                pdf_container.style.height = IsMobile() ? "1200px" : "820px";

                //Loop and render all pages.
                for (var i = 1; i <= pdfDoc.numPages; i++) {
                    RenderPage(pdf_container, i);
                }
            });
        };
        function RenderPage(pdf_container, num) {
            pdfDoc.getPage(num).then(function (page) {
                //Create Canvas element and append to the Container DIV.
                var canvas = document.createElement('canvas');
                canvas.id = 'pdf-' + num;
                ctx = canvas.getContext('2d');
                pdf_container.appendChild(canvas);

                //Create and add empty DIV to add SPACE between pages.
                var spacer = document.createElement("div");
                spacer.style.height = "20px";
                pdf_container.appendChild(spacer);

                //Set the Canvas dimensions using ViewPort and Scale.
                var viewport = page.getViewport({ scale: scale });
                canvas.height = resolution * viewport.height;
                canvas.width = resolution * viewport.width;

                //Render the PDF page.
                var renderContext = {
                    canvasContext: ctx,
                    viewport: viewport,
                    transform: [resolution, 0, 0, resolution, 0, 0]
                };

                page.render(renderContext);
            });
        };
        $(document).on('click', '.toggle-password', function() {

            $(this).toggleClass("fa-eye fa-eye-slash");

            var password = $("#password");
            var password_confirmation = $("#password_confirmation");
            password.attr('type') === 'password' ? password.attr('type','text') : password.attr('type','password')
            password_confirmation.attr('type') === 'password' ? password_confirmation.attr('type','text') : password_confirmation.attr('type','password')
        });
        function IsMobile() {
            var r = new RegExp("Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini");
            return r.test(navigator.userAgent);
        }
    </script>
@endsection
