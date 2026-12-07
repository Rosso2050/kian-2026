@extends('layouts.site.master')

@section('title', __('lang.signup'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css') }}" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <style>
        /* KIAN Luxury Registration Page Styling */
        #content {
            padding: 30px 0 60px;
            background: var(--kian-bg);
            min-height: 80vh;
        }

        .kian-reg-wrapper {
            max-width: 860px;
            margin: 0 auto;
        }

        /* Contract Notice Banner */
        .kian-contract-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: var(--kian-surface);
            border: 1.5px solid var(--kian-border);
            border-radius: var(--kian-radius-lg, 16px);
            padding: 16px 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            flex-wrap: wrap;
        }
        .kian-contract-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .kian-contract-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--kian-gold-subtle, rgba(212, 168, 67, 0.14));
            color: var(--kian-gold, #D4A843);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .kian-contract-text h4 {
            margin: 0 0 3px;
            font-size: 15px;
            font-weight: 800;
            color: var(--kian-text-main);
        }
        .kian-contract-text p {
            margin: 0;
            font-size: 12.5px;
            color: var(--kian-text-secondary);
        }
        #pdf_container {
            background: var(--kian-surface);
            border: 1px solid var(--kian-border);
            text-align: center;
            display: none;
            padding: 18px;
            border-radius: var(--kian-radius-lg, 16px);
            margin-bottom: 24px;
            overflow: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* Header Title */
        .content-title {
            text-align: center;
            margin-bottom: 28px;
        }
        .content-title .title {
            font-size: 30px;
            font-weight: 900;
            color: var(--kian-text-main);
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        .content-title .title-desc {
            font-size: 14px;
            color: var(--kian-text-secondary);
            margin: 0;
        }
        .content-title .title-desc a {
            color: var(--kian-gold, #D4A843);
            font-weight: 800;
            text-decoration: underline;
        }

        /* Registration Form Card */
        #register-form {
            background: var(--kian-surface);
            border: 1.5px solid var(--kian-border);
            border-radius: var(--kian-radius-xl, 24px);
            padding: 38px 36px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            margin-bottom: 40px;
        }

        /* Section Headings */
        .kian-form-section-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--kian-text-main);
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            margin: 28px 0 22px;
            border-bottom: 2px solid var(--kian-border);
            position: relative;
            text-transform: uppercase;
        }
        .kian-form-section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            inset-inline-start: 0;
            width: 70px;
            height: 2px;
            background: linear-gradient(90deg, #D4A843, #B8862B);
            border-radius: 2px;
        }

        /* Instructions Alert Box */
        .kian-reg-alert {
            background: rgba(99, 102, 241, 0.06);
            border: 1.5px solid rgba(99, 102, 241, 0.22);
            border-radius: var(--kian-radius-lg, 16px);
            padding: 18px 22px;
            margin-bottom: 26px;
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }
        .kian-reg-alert-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(99, 102, 241, 0.14);
            color: var(--kian-indigo, #6366F1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            margin-top: 2px;
        }
        .kian-reg-alert-content {
            flex: 1;
        }
        .kian-reg-alert-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--kian-text-main);
            margin: 0 0 8px;
        }
        .kian-reg-alert-list {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            color: var(--kian-text-secondary);
        }
        .kian-reg-alert-list li {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form Labels & Fields */
        .kian-field {
            margin-bottom: 20px;
        }
        .kian-field label,
        .kian-field .form-label {
            font-size: 13px !important;
            font-weight: 700 !important;
            color: var(--kian-text-main) !important;
            margin-bottom: 8px !important;
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
        }
        .kian-field .text-danger {
            color: #EF4444 !important;
            font-weight: 800;
        }

        /* Password Toggle */
        .kian-password-wrap {
            position: relative;
        }
        .kian-password-wrap .form-control {
            padding-inline-end: 42px !important;
        }
        .kian-password-wrap .toggle-password {
            position: absolute;
            inset-inline-end: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--kian-text-muted);
            cursor: pointer;
            font-size: 16px;
            transition: color 0.2s ease;
            z-index: 5;
        }
        .kian-password-wrap .toggle-password:hover {
            color: var(--kian-indigo);
        }

        /* Custom Agreement Checkbox */
        .kian-agreement-card {
            background: var(--kian-surface-soft);
            border: 1.5px solid var(--kian-border);
            border-radius: var(--kian-radius-md, 12px);
            padding: 16px 20px;
            margin: 26px 0 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--kian-text-main);
            cursor: pointer;
        }
        .kian-agreement-card input[type="checkbox"] {
            width: 20px !important;
            height: 20px !important;
            accent-color: var(--kian-indigo) !important;
            cursor: pointer;
            margin: 0 !important;
        }

        @media (max-width: 767px) {
            #register-form {
                padding: 24px 18px;
            }
            .kian-contract-banner {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }
            .kian-contract-info {
                flex-direction: column;
                text-align: center;
            }
            .kian-contract-banner .btn {
                width: 100%;
            }
        }
    </style>
@endsection

@section('content')
    @include('layouts.site.modals.terms')

    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{ route('home') }}">@lang('lang.Home')</a></li>
                    <li class="active">@lang('lang.SignUp')</li>
                </ul>
            </div>
        </div>

        <div class="container">
            <div class="kian-reg-wrapper">
                @include('layouts.system.alert')

                <!-- Contract Reading Card -->
                <div class="kian-contract-banner">
                    <div class="kian-contract-info">
                        <div class="kian-contract-icon">
                            <i class="fa fa-file-text-o"></i>
                        </div>
                        <div class="kian-contract-text">
                            <h4>@lang('lang.agency_contract_title')</h4>
                            <p>@lang('lang.please read contract carefully')</p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-gold" id="btnPreview" onclick="LoadPdfFromUrl('{{ url("contract.pdf") }}')">
                        <i class="fa fa-eye"></i> @lang('lang.view_contract_terms')
                    </button>
                </div>
                <div id="pdf_container"></div>

                <!-- Page Header Title -->
                <header class="content-title">
                    <h1 class="title">@lang('lang.SignUp')</h1>
                    <p class="title-desc">
                        @lang('lang.If you already have an account, please login at')
                        <a href="{{ route('login') }}">@lang('lang.login')</a>.
                    </p>
                </header>

                <!-- Registration Form -->
                <form action="{{ route('register_store') }}" method="post" id="register-form" enctype="multipart/form-data">
                    @csrf

                    <!-- STEP 1: SPONSOR / REFERRAL IR -->
                    <div class="kian-field">
                        <label for="search_tree" class="form-label">
                            <i class="fa fa-user-plus text-primary"></i>
                            @lang('lang.referral_ir')
                            <span class="text-danger">*</span>
                        </label>
                        <select name="referrer_id" id="search_tree" autocomplete="new-password" required class="form-control input-lg" style="width: 100%;"></select>
                        <small class="form-text text-muted" style="margin-top: 6px;">@lang('lang.ir_search_hint')</small>
                    </div>

                    <!-- STEP 2: PERSONAL DETAILS -->
                    <div id="register_step_2">
                        <!-- Instructions Alert -->
                        <div class="kian-reg-alert">
                            <div class="kian-reg-alert-icon">
                                <i class="fa fa-info-circle"></i>
                            </div>
                            <div class="kian-reg-alert-content">
                                <h5 class="kian-reg-alert-title">@lang('lang.reg_guidelines_title')</h5>
                                <ul class="kian-reg-alert-list">
                                    <li>
                                        <i class="fa fa-check-circle text-primary"></i>
                                        @lang('lang.please Type Mobile and NID By English Numbers ...')
                                    </li>
                                    <li>
                                        <i class="fa fa-check-circle text-primary"></i>
                                        @lang('lang.after enter mobile Number Press Verify to receive SMS OTP and enter it in OTP field')
                                    </li>
                                    <li>
                                        <i class="fa fa-whatsapp text-success" style="font-size: 16px;"></i>
                                        <strong class="text-success">@lang('lang.Please Write Whatsapp Mobile Number')</strong>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <h2 class="kian-form-section-title">
                            <i class="fa fa-user-circle text-primary"></i>
                            @lang('lang.YOUR PERSONAL DETAILS')
                        </h2>

                        <!-- Mobile & OTP Verification Block -->
                        <div class="row">
                            <div class="col-md-7 col-sm-12">
                                <div class="kian-field">
                                    <label for="mobile" class="form-label">
                                        <i class="fa fa-whatsapp text-success" style="font-size: 16px;"></i>
                                        @lang('lang.mobile')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group" style="display: flex; align-items: stretch;">
                                        <input placeholder="@lang('lang.Please Write Whatsapp Mobile Number')" type="tel" minlength="11" maxlength="11" value="{{ old('mobile') }}" name="mobile" id="mobile" required class="form-control input-lg" style="border-start-end-radius: 0 !important; border-end-end-radius: 0 !important; flex: 1;">
                                        <div class="input-group-btn" style="display: flex;">
                                            <button type="button" onclick="send_mobile_verify()" class="btn btn-gold" style="height: 48px; font-weight: 800; border-start-start-radius: 0 !important; border-end-start-radius: 0 !important; border-start-end-radius: var(--kian-radius-md, 10px) !important; border-end-end-radius: var(--kian-radius-md, 10px) !important; background: linear-gradient(135deg, #D4A843 0%, #B8862B 100%); color: #0A0F1D; border: none; padding: 0 18px; display: inline-flex; align-items: center; gap: 6px;">
                                                <i class="fa fa-paper-plane"></i> @lang('lang.send OTP Code')
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5 col-sm-12">
                                <div class="kian-field">
                                    <label for="mobile_otp" class="form-label">
                                        <i class="fa fa-key text-warning"></i>
                                        @lang('lang.OTP Code')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="mobile_otp" id="mobile_otp" required minlength="5" class="form-control input-lg" placeholder="@lang('lang.otp_placeholder')">
                                </div>
                            </div>
                        </div>

                        <!-- Fullname -->
                        <div class="kian-field">
                            <label for="fullname" class="form-label">
                                <i class="fa fa-id-card-o text-primary"></i>
                                @lang('lang.fullname')
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" value="{{ old('fullname') }}" name="fullname" id="fullname" required class="form-control input-lg" placeholder="@lang('lang.fullname_placeholder')">
                        </div>

                        <!-- Attachments Row (Photo + NID Front + NID Back) -->
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="kian-field">
                                    <label for="photo" class="form-label">
                                        <i class="fa fa-camera text-primary"></i>
                                        @lang('lang.photo')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="photo" id="photo" required class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="kian-field">
                                    <label for="nid_front" class="form-label">
                                        <i class="fa fa-id-badge text-primary"></i>
                                        @lang('lang.nid_front')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="nid_front" id="nid_front" required class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="kian-field">
                                    <label for="nid_back" class="form-label">
                                        <i class="fa fa-id-badge text-primary"></i>
                                        @lang('lang.nid_back')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" name="nid_back" id="nid_back" required class="form-control" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <!-- Email & National ID -->
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="kian-field">
                                    <label for="email" class="form-label">
                                        <i class="fa fa-envelope-o text-primary"></i>
                                        @lang('lang.email')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" value="{{ old('email') }}" id="email" maxlength="100" required class="form-control input-lg" placeholder="example@email.com">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="kian-field">
                                    <label for="national_id" class="form-label">
                                        <i class="fa fa-address-card text-primary"></i>
                                        @lang('lang.national_id')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="national_id" value="{{ old('national_id') }}" id="national_id" required class="form-control input-lg" placeholder="@lang('lang.national_id_placeholder')">
                                </div>
                            </div>
                        </div>

                        <!-- Gender, Heir Name, Heir Relationship -->
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <div class="kian-field">
                                    <label for="gender" class="form-label">
                                        <i class="fa fa-venus-mars text-primary"></i>
                                        @lang('lang.gender')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select required name="gender" id="gender" class="form-control input-lg">
                                        @foreach(GENDERS as $i => $team)
                                            <option {{ old('gender') == $i ? 'selected' : '' }} value="{{ $i }}">{{ $team[app()->getLocale()] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="kian-field">
                                    <label for="heir_name" class="form-label">
                                        <i class="fa fa-user text-primary"></i>
                                        @lang('lang.heir_name')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" required value="{{ old('heir_name') }}" class="form-control input-lg" name="heir_name" id="heir_name" placeholder="@lang('lang.heir_name_placeholder')">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="kian-field">
                                    <label for="heir_relationship" class="form-label">
                                        <i class="fa fa-users text-primary"></i>
                                        @lang('lang.heir_relation')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select required class="form-control input-lg" name="heir_relationship" id="heir_relationship">
                                        <option value="">@lang('lang.select_relationship')</option>
                                        @foreach(RELATIONS as $i => $item)
                                            <option value="{{ $i }}" {{ old('heir_relationship') == $i ? 'selected' : '' }}>{{ $item[app()->getLocale()] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Team Selection -->
                        <div class="kian-field">
                            <label for="team_id" class="form-label">
                                <i class="fa fa-sitemap text-primary"></i>
                                @lang('lang.team')
                                <span class="text-danger">*</span>
                            </label>
                            <select required class="form-control input-lg" name="team_id" id="team_id">
                                <option value="">@lang('lang.select_team')</option>
                                @foreach(\App\Entities\Team::where('status', 1)->get() as $team)
                                    <option {{ old('team_id') == $team->id ? 'selected' : '' }} value="{{ $team->id }}">{{ $team->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ADDRESS SECTION -->
                        <h2 class="kian-form-section-title">
                            <i class="fa fa-map-marker text-primary"></i>
                            @lang('lang.address')
                        </h2>

                        <!-- Country & City -->
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="kian-field">
                                    <label for="country_id" class="form-label">
                                        <i class="fa fa-globe text-primary"></i>
                                        @lang('lang.country')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select onchange="select_change('#country_id', '#city_id', '{{ route('get_cities') }}')" name="country_id" id="country_id" required class="form-control input-lg">
                                        @foreach(\App\Entities\Country::all() as $item)
                                            <option value="{{ $item->id }}" {{ $item->id == 59 ? 'selected' : '' }}>{{ $item['name_'.app()->getLocale()] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="kian-field">
                                    <label for="city_id" class="form-label">
                                        <i class="fa fa-building-o text-primary"></i>
                                        @lang('lang.city')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select required class="form-control input-lg" name="city_id" id="city_id">
                                        <option value="">@lang('lang.select_city_govern')</option>
                                        @foreach(\App\Entities\City::where('country_id', 59)->get() as $item)
                                            <option {{ $item->id == 3934 ? 'selected' : '' }} value="{{ $item->id }}">{{ $item['name_'.app()->getLocale()] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Address -->
                        <div class="kian-field">
                            <label for="address" class="form-label">
                                <i class="fa fa-home text-primary"></i>
                                @lang('lang.address')
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" value="{{ old('address') }}" name="address" id="address" required class="form-control input-lg" placeholder="@lang('lang.address_placeholder')">
                        </div>

                        <!-- PASSWORD SECTION -->
                        <h2 class="kian-form-section-title">
                            <i class="fa fa-lock text-primary"></i>
                            @lang('lang.password_and_security')
                        </h2>

                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="kian-field">
                                    <label for="password" class="form-label">
                                        <i class="fa fa-key text-primary"></i>
                                        @lang('lang.Password')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="kian-password-wrap">
                                        <input type="password" name="password" id="password" required class="form-control input-lg" placeholder="@lang('lang.password_placeholder')">
                                        <span class="fa fa-fw fa-eye toggle-password" title="@lang('lang.toggle_password_title')"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="kian-field">
                                    <label for="password_confirmation" class="form-label">
                                        <i class="fa fa-check-square-o text-primary"></i>
                                        @lang('lang.Confirm Password')
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="kian-password-wrap">
                                        <input type="password" name="password_confirmation" id="password_confirmation" required class="form-control input-lg" placeholder="@lang('lang.password_confirm_placeholder')">
                                        <span class="fa fa-fw fa-eye toggle-password" title="@lang('lang.toggle_password_title')"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Agreement Checkbox -->
                        <label class="kian-agreement-card">
                            <input required type="checkbox" name="agree_terms" id="agree_terms">
                            <span>
                                @lang('lang.I have reed and agree to the')
                                <a href="javascript:void(0)" onclick="$('#terms_modal').modal('show')" style="color: var(--kian-indigo); text-decoration: underline;">@lang('lang.membership_terms_contract')</a>.
                            </span>
                        </label>

                        <!-- Submit Button -->
                        <button type="submit" class="kian-submit-btn">
                            <i class="fa fa-user-plus"></i>
                            @lang('lang.SignUp')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ asset('site/node_modules/select2/dist/js/select2.full.min.js') }}"></script>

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
            },
            search: true,
            minimumInputLength: 4,
            placeholder: '{{ __('lang.ir_select_placeholder') }}'
        });
    </script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf_viewer.min.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript">
        var pdfjsLib = window['pdfjs-dist/build/pdf'];
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
        var pdfDoc = null;
        var scale = 1;
        var resolution = IsMobile() ? 1.5 : 1;

        function LoadPdfFromUrl(url) {
            pdfjsLib.getDocument(url).promise.then(function (pdfDoc_) {
                pdfDoc = pdfDoc_;
                var pdf_container = document.getElementById("pdf_container");
                pdf_container.style.display = "block";
                pdf_container.style.height = IsMobile() ? "1200px" : "820px";
                pdf_container.innerHTML = "";

                for (var i = 1; i <= pdfDoc.numPages; i++) {
                    RenderPage(pdf_container, i);
                }
            });
        }

        function RenderPage(pdf_container, num) {
            pdfDoc.getPage(num).then(function (page) {
                var canvas = document.createElement('canvas');
                canvas.id = 'pdf-' + num;
                ctx = canvas.getContext('2d');
                pdf_container.appendChild(canvas);

                var spacer = document.createElement("div");
                spacer.style.height = "20px";
                pdf_container.appendChild(spacer);

                var viewport = page.getViewport({ scale: scale });
                canvas.height = resolution * viewport.height;
                canvas.width = resolution * viewport.width;

                var renderContext = {
                    canvasContext: ctx,
                    viewport: viewport,
                    transform: [resolution, 0, 0, resolution, 0, 0]
                };

                page.render(renderContext);
            });
        }

        $(document).on('click', '.toggle-password', function() {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var password = $("#password");
            var password_confirmation = $("#password_confirmation");
            password.attr('type') === 'password' ? password.attr('type', 'text') : password.attr('type', 'password');
            password_confirmation.attr('type') === 'password' ? password_confirmation.attr('type', 'text') : password_confirmation.attr('type', 'password');
        });

        function IsMobile() {
            var r = new RegExp("Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini");
            return r.test(navigator.userAgent);
        }
    </script>
@endsection
