@extends('layouts.site.master')
@section('title', __('lang.update') . ' ' . __('lang.profile'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <style>
        .kian-profile-page {
            background-color: var(--kian-bg);
            min-height: 75vh;
            padding: 24px 0 60px;
        }

        .profile-hero-header {
            background: linear-gradient(135deg, #0b1f36 0%, #17385c 50%, #1e4b7a 100%);
            border-radius: var(--kian-radius-lg);
            padding: 26px 30px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 28px rgba(11, 31, 54, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-card {
            background: var(--kian-surface);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-lg);
            padding: 28px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .profile-section-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--kian-text-main);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--kian-border);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .profile-field-wrap {
            margin-bottom: 18px;
        }

        .profile-field-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--kian-text-main);
            margin-bottom: 6px;
            display: block;
        }

        .profile-readonly-val {
            background: var(--kian-surface-soft);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-sm);
            padding: 10px 14px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--kian-text-main);
            display: block;
        }
    </style>
@endsection

@section('content')
<section class="kian-profile-page">
    <div class="container">
        {{-- Breadcrumbs --}}
        <ul class="kian-shop-breadcrumbs mb-3">
            <li><a href="{{ route('home') }}"><i class="fa fa-home mr-1"></i> @lang('lang.home')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li class="font-weight-bold" style="color: var(--kian-indigo);">@lang('lang.update') @lang('lang.profile')</li>
        </ul>

        @include('layouts.system.alert')

        {{-- Hero Header --}}
        <div class="profile-hero-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px;">
                <div class="d-flex align-items-center" style="gap: 16px;">
                    <div style="width: 72px; height: 72px; border-radius: 50%; overflow: hidden; background: #0f172a; border: 3px solid rgba(255, 255, 255, 0.25); display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 14px rgba(0,0,0,0.2);">
                        @if(!is_null($user->photo))
                            <img src="{{ url('users/'.$user->photo) }}" alt="{{ $user->fullname }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fa fa-user" style="font-size: 32px; color: #94a3b8;"></i>
                        @endif
                    </div>
                    <div>
                        <div class="d-flex align-items-center mb-1" style="gap: 8px;">
                            <span class="badge" style="background: rgba(212, 168, 67, 0.2); color: #f5d379; border: 1px solid rgba(212, 168, 67, 0.4); border-radius: 999px; padding: 3px 10px; font-size: 11px; font-weight: 700;">
                                IR: {{ $user->ref_id }}
                            </span>
                            @if(isset($user->team->title))
                                <span class="badge badge-light" style="border-radius: 999px; font-size: 11px;">
                                    فريق: {{ $user->team->title }}
                                </span>
                            @endif
                        </div>
                        <h1 class="text-white font-weight-bold mb-0" style="font-size: 24px;">
                            {{ $user->fullname }}
                        </h1>
                    </div>
                </div>

                <div>
                    <a href="{{ route('site.bank') }}" class="btn btn-sm btn-outline-light font-weight-bold" style="border-radius: var(--kian-radius-md); padding: 8px 18px;">
                        <i class="fa fa-wallet mr-1"></i> المحفظة والبنك
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10 col-12">
                <form action="{{ route('site.profile.update') }}" method="post" id="register-form" enctype="multipart/form-data">
                    @csrf

                    {{-- Section 1: Referral & Core Details --}}
                    <div class="profile-card">
                        <h3 class="profile-section-title">
                            <i class="fa fa-id-badge text-primary"></i>
                            <span>بيانات العضوية والحساب (Membership Info)</span>
                        </h3>

                        <div class="row">
                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.referral_ir') (المعرّف المباشر):</label>
                                <span class="profile-readonly-val">
                                    {{ optional($user->referrer)->fullname ?? 'System' }} [{{ optional($user->referrer)->ref_id ?? 'N/A' }}]
                                </span>
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.fullname') (الاسم المسجل):</label>
                                <span class="profile-readonly-val">
                                    {{ $user->fullname }} [{{ $user->ref_id }}]
                                </span>
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.mobile') (رقم الهاتف):</label>
                                <span class="profile-readonly-val">{{ $user->mobile }}</span>
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.national_id') (الرقم القومي / الهوية):</label>
                                <span class="profile-readonly-val">{{ $user->national_id }}</span>
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.gender') (النوع):</label>
                                <span class="profile-readonly-val">{{ GENDERS[$user->gender][app()->getLocale()] ?? 'N/A' }}</span>
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">تحديث الصورة الشخصية (@lang('lang.photo')):</label>
                                <input type="file" name="photo" id="photo" class="form-control" style="border-radius: var(--kian-radius-sm); height: 42px; padding: 6px;">
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Contact & Address --}}
                    <div class="profile-card">
                        <h3 class="profile-section-title">
                            <i class="fa fa-map-marker-alt text-success"></i>
                            <span>@lang('lang.address') والسوق المعتمد</span>
                        </h3>

                        <div class="row">
                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.email') (البريد الإلكتروني):</label>
                                <input type="email" value="{{ $user->email }}" name="email" id="email" class="form-control" required style="border-radius: var(--kian-radius-sm); height: 42px;">
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.country') (الدولة المعتمدة):</label>
                                <select onchange="select_change('#country_id', '#city_id', '{{ route('get_cities') }}')" name="country_id" id="country_id" class="form-control" style="border-radius: var(--kian-radius-sm); height: 42px;">
                                    @foreach(\App\Entities\Country::all() as $item)
                                        <option value="{{ $item->id }}" {{ $item->id == $user->country_id ? 'selected' : '' }}>
                                            {{ country_group_flag($item->code) }} {{ $item['name_'.app()->getLocale()] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.city') (المدينة / المنطقة):</label>
                                <select class="form-control" name="city_id" id="city_id" style="border-radius: var(--kian-radius-sm); height: 42px;">
                                    <option value=""> - -</option>
                                    @foreach(\App\Entities\City::where('country_id', $user->country_id)->get() as $item)
                                        <option {{ $item->id == $user->city_id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item['name_'.app()->getLocale()] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">@lang('lang.address') (العنوان التفصيلي):</label>
                                <input type="text" value="{{ $user->address }}" name="address" id="address" class="form-control" style="border-radius: var(--kian-radius-sm); height: 42px;">
                            </div>
                        </div>
                    </div>

                    {{-- Section 3: Password Update --}}
                    <div class="profile-card">
                        <h3 class="profile-section-title">
                            <i class="fa fa-lock text-warning"></i>
                            <span>تغيير كلمة المرور (Security & Password)</span>
                        </h3>

                        <div class="row">
                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">كلمة المرور الجديدة (New Password):</label>
                                <input type="password" name="password" id="password" class="form-control" placeholder="اتركه فارغاً إذا كنت لا ترغب بتغييره" style="border-radius: var(--kian-radius-sm); height: 42px;">
                            </div>

                            <div class="col-md-6 profile-field-wrap">
                                <label class="profile-field-label">تأكيد كلمة المرور الجديدة:</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="أعد إدخال كلمة المرور" style="border-radius: var(--kian-radius-sm); height: 42px;">
                            </div>
                        </div>

                        <div class="pt-3 border-top mt-2">
                            <button type="submit" class="kian-btn-primary font-weight-bold" style="padding: 12px 36px; font-size: 14px; border-radius: var(--kian-radius-md); box-shadow: 0 4px 14px rgba(67, 56, 202, 0.3);">
                                <i class="fa fa-save mr-1"></i> @lang('lang.update') (حفظ التعديلات)
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
    <script src="{{ asset('site/node_modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            if ($('#country_id').length) {
                $('#country_id').select2({ width: '100%' });
            }
            if ($('#city_id').length) {
                $('#city_id').select2({ width: '100%' });
            }
        });
    </script>
@endsection
