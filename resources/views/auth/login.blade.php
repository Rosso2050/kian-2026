@extends('layouts.site.master')
@section('title', __('lang.login'))

@section('styles')
<style>
    :root {
        --kian-accent-gold: var(--kian-gold, #D4A843);
        --kian-accent-gold-dark: var(--kian-gold-hover, #B8862B);
        --kian-accent-teal: var(--kian-teal, #0D9488);
        --kian-text-primary: var(--kian-text-main, #111827);
        --kian-transition: var(--kian-transition-fast, 0.2s ease);
    }
    html[data-theme="dark"],
    html.dark-mode,
    body.dark-mode {
        --kian-accent-gold: #D4A843;
        --kian-accent-gold-dark: #B8862B;
        --kian-accent-teal: #14B8A6;
        --kian-text-primary: #F9FAFB;
    }

    .kian-auth-page {
        padding: 40px 0 70px;
        background: var(--kian-bg);
        min-height: 75vh;
        display: flex;
        align-items: center;
    }
    .kian-auth-container {
        max-width: 1040px;
        margin: 0 auto;
        width: 100%;
        padding: 0 16px;
    }
    .kian-auth-header {
        text-align: center;
        margin-bottom: 32px;
    }
    .kian-auth-header h1 {
        font-size: 30px;
        font-weight: 800;
        color: var(--kian-text-primary);
        margin: 0 0 10px;
        letter-spacing: -0.02em;
    }
    .kian-auth-header p {
        font-size: 15px;
        color: var(--kian-text-muted);
        margin: 0;
    }
    .kian-auth-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 28px;
        align-items: stretch;
    }
    @media (max-width: 860px) {
        .kian-auth-grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }
    }

    .kian-auth-card {
        background: var(--kian-surface);
        border: 1px solid var(--kian-border);
        border-radius: var(--kian-radius-lg);
        box-shadow: var(--kian-shadow-sm);
        padding: 36px 32px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: border-color var(--kian-transition), box-shadow var(--kian-transition);
    }
    .kian-auth-card:hover {
        border-color: var(--kian-border-focus);
        box-shadow: var(--kian-shadow-md);
    }

    /* Promo Card */
    .kian-auth-promo {
        background: linear-gradient(145deg, var(--kian-surface-soft) 0%, var(--kian-surface) 100%);
        border: 1px solid var(--kian-border);
    }
    .kian-promo-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: var(--kian-radius-full);
        background: rgba(197, 155, 39, 0.14);
        color: var(--kian-accent-gold);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 16px;
        width: fit-content;
    }
    .kian-auth-promo h2 {
        font-size: 24px;
        font-weight: 800;
        color: var(--kian-text-primary);
        margin: 0 0 12px;
    }
    .kian-auth-promo p {
        font-size: 14px;
        color: var(--kian-text-secondary);
        line-height: 1.6;
        margin-bottom: 24px;
    }
    .kian-promo-list {
        list-style: none;
        padding: 0;
        margin: 0 0 32px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .kian-promo-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14px;
        color: var(--kian-text-secondary);
        line-height: 1.45;
    }
    .kian-promo-icon {
        width: 28px;
        height: 28px;
        border-radius: var(--kian-radius-full);
        background: rgba(13, 148, 136, 0.12);
        color: var(--kian-accent-teal);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 13px;
    }

    /* Form Card */
    .kian-auth-form-card h2 {
        font-size: 24px;
        font-weight: 800;
        color: var(--kian-text-primary);
        margin: 0 0 8px;
    }
    .kian-auth-form-card .subtitle {
        font-size: 14px;
        color: var(--kian-text-muted);
        margin-bottom: 24px;
    }

    .kian-form-group {
        margin-bottom: 20px;
    }
    .kian-form-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--kian-text-secondary);
        margin-bottom: 8px;
    }
    .kian-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    .kian-input-icon {
        position: absolute;
        inset-inline-start: 14px;
        color: var(--kian-text-muted);
        pointer-events: none;
        display: flex;
        align-items: center;
        font-size: 16px;
    }
    .kian-form-input {
        width: 100%;
        height: 48px;
        padding: 0 16px;
        padding-inline-start: 42px;
        padding-inline-end: 42px;
        background: var(--kian-surface-soft);
        border: 1px solid var(--kian-border);
        border-radius: var(--kian-radius-md);
        color: var(--kian-text-primary);
        font-size: 14px;
        font-family: inherit;
        transition: all var(--kian-transition);
        outline: none;
    }
    .kian-form-input:focus {
        border-color: var(--kian-accent-gold);
        background: var(--kian-surface);
        box-shadow: 0 0 0 3px rgba(197, 155, 39, 0.18);
    }
    .kian-toggle-pwd {
        position: absolute;
        inset-inline-end: 12px;
        background: none;
        border: none;
        color: var(--kian-text-muted);
        cursor: pointer;
        padding: 6px;
        display: flex;
        align-items: center;
        font-size: 16px;
        border-radius: 4px;
        transition: color var(--kian-transition);
    }
    .kian-toggle-pwd:hover {
        color: var(--kian-text-primary);
    }

    .kian-form-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        font-size: 13px;
    }
    .kian-checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        color: var(--kian-text-secondary);
        font-weight: 500;
        user-select: none;
    }
    .kian-checkbox-label input[type="checkbox"] {
        accent-color: var(--kian-accent-gold);
        width: 16px;
        height: 16px;
        cursor: pointer;
    }
    .kian-forgot-link {
        color: var(--kian-accent-gold);
        font-weight: 600;
        text-decoration: none;
        transition: opacity var(--kian-transition);
    }
    .kian-forgot-link:hover {
        text-decoration: underline;
        opacity: 0.9;
    }

    .kian-submit-btn {
        width: 100%;
        height: 50px;
        background: linear-gradient(135deg, var(--kian-gold, #D4A843) 0%, var(--kian-gold-hover, #B8862B) 100%);
        color: #FFFFFF !important;
        font-weight: 800;
        font-size: 15px;
        border: none;
        border-radius: var(--kian-radius-md, 10px);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(212, 168, 67, 0.28);
        transition: all var(--kian-transition-fast, 0.2s ease);
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
        text-decoration: none !important;
    }
    .kian-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(212, 168, 67, 0.45);
        background: linear-gradient(135deg, #E6BA54 0%, #C29633 100%);
        color: #FFFFFF !important;
    }
    .kian-submit-btn *,
    .kian-submit-btn:hover * {
        color: #FFFFFF !important;
    }

    /* Dark Mode Contrast Guarantee */
    html[data-theme="dark"] .kian-submit-btn,
    html.dark-mode .kian-submit-btn,
    body.dark-mode .kian-submit-btn {
        background: linear-gradient(135deg, #D4A843 0%, #B8862B 100%) !important;
        color: #FFFFFF !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5) !important;
        box-shadow: 0 4px 16px rgba(212, 168, 67, 0.35) !important;
    }
    html[data-theme="dark"] .kian-submit-btn:hover,
    html.dark-mode .kian-submit-btn:hover,
    body.dark-mode .kian-submit-btn:hover {
        background: linear-gradient(135deg, #E6BA54 0%, #C29633 100%) !important;
        color: #FFFFFF !important;
        box-shadow: 0 6px 22px rgba(212, 168, 67, 0.5) !important;
    }
    .kian-register-btn {
        width: 100%;
        height: 48px;
        background: transparent;
        color: var(--kian-text-primary);
        font-weight: 700;
        font-size: 14px;
        border: 1.5px solid var(--kian-border);
        border-radius: var(--kian-radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all var(--kian-transition);
    }
    .kian-register-btn:hover {
        border-color: var(--kian-accent-gold);
        color: var(--kian-accent-gold);
        background: rgba(197, 155, 39, 0.08);
    }

    .kian-error-msg {
        color: var(--kian-danger);
        font-size: 12px;
        margin-top: 5px;
        display: block;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<section class="kian-auth-page">
    <div class="kian-auth-container">
        <div class="kian-auth-header">
            <h1>@lang('lang.login')</h1>
            <p>{{ app()->getLocale() == 'ar' ? 'سجّل الدخول للوصول إلى حسابك وسلتك ولوحة تحكم الأعضاء' : 'Sign in to access your account, orders and member portal' }}</p>
        </div>

        <div class="kian-auth-grid">
            <!-- New Customer / Join KIAN -->
            <div class="kian-auth-card kian-auth-promo">
                <div>
                    <span class="kian-promo-badge">
                        <i class="fa fa-star"></i> {{ app()->getLocale() == 'ar' ? 'عضوية كيان المتميزة' : 'KIAN Membership' }}
                    </span>
                    <h2>{{ app()->getLocale() == 'ar' ? 'حساب جديد في كيان' : 'New to KIAN?' }}</h2>
                    <p>{{ app()->getLocale() == 'ar' ? 'انضم إلى مجتمع كيان الرائد في التجارة الإلكترونية، واستفد من باقات الأعمال ونقاط BV وعمولات التوازن الثنائي المباشرة.' : 'Join the leading e-commerce community. Explore business packages, accumulate BV points, and enjoy binary compensation benefits.' }}</p>

                    <ul class="kian-promo-list">
                        <li class="kian-promo-item">
                            <span class="kian-promo-icon"><i class="fa fa-shopping-bag"></i></span>
                            <span>{{ app()->getLocale() == 'ar' ? 'تسوق فوري لآلاف المنتجات والباقات الحصرية بأسعار عملتك المحلية' : 'Instant shopping for thousands of products & VIP packages' }}</span>
                        </li>
                        <li class="kian-promo-item">
                            <span class="kian-promo-icon"><i class="fa fa-cube"></i></span>
                            <span>{{ app()->getLocale() == 'ar' ? 'احتساب نقاط BV وتحديث فوري للمحفظة والعمولات' : 'Automated BV tracking with multi-currency wallet management' }}</span>
                        </li>
                        <li class="kian-promo-item">
                            <span class="kian-promo-icon"><i class="fa fa-truck"></i></span>
                            <span>{{ app()->getLocale() == 'ar' ? 'تتبع لحظي لحالة الشحن وطلبات التوصيل حتى باب منزلك' : 'Real-time order tracking and expedited local fulfillment' }}</span>
                        </li>
                    </ul>
                </div>

                <a href="{{ url('register') }}" class="kian-register-btn">
                    <i class="fa fa-user-plus"></i>
                    {{ app()->getLocale() == 'ar' ? 'إنشاء حساب جديد' : 'Create an Account' }}
                </a>
            </div>

            <!-- Login Form -->
            <div class="kian-auth-card kian-auth-form-card">
                <div>
                    <h2>{{ app()->getLocale() == 'ar' ? 'تسجيل الدخول' : 'Sign In' }}</h2>
                    <p class="subtitle">{{ app()->getLocale() == 'ar' ? 'أدخل كود العضوية (IR) وكلمة المرور للمتابعة' : 'Enter your IR code and password to continue' }}</p>

                    @include('layouts.system.alert')

                    <form id="login-form" method="POST" action="{{ route('login') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- IR Code -->
                        <div class="kian-form-group">
                            <label class="kian-form-label" for="x_ref_id">
                                {{ app()->getLocale() == 'ar' ? 'كود العضوية (IR) *' : 'IR Member Code *' }}
                            </label>
                            <div class="kian-input-wrapper">
                                <span class="kian-input-icon"><i class="fa fa-id-badge"></i></span>
                                <input type="text"
                                       required
                                       class="kian-form-input"
                                       name="ref_id"
                                       id="x_ref_id"
                                       autocomplete="username"
                                       value="{{ old('ref_id') }}"
                                       placeholder="{{ app()->getLocale() == 'ar' ? 'أدخل رمز العضوية IR' : 'e.g. 100021' }}">
                            </div>
                            @error('ref_id')
                                <span class="kian-error-msg"><strong>{{ $message }}</strong></span>
                            @enderror
                            @error('email')
                                <span class="kian-error-msg"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="kian-form-group">
                            <label class="kian-form-label" for="x_password">
                                {{ app()->getLocale() == 'ar' ? 'كلمة المرور *' : 'Password *' }}
                            </label>
                            <div class="kian-input-wrapper">
                                <span class="kian-input-icon"><i class="fa fa-lock"></i></span>
                                <input type="password"
                                       name="password"
                                       id="x_password"
                                       required
                                       class="kian-form-input"
                                       placeholder="{{ app()->getLocale() == 'ar' ? 'كلمة المرور الخاصة بك' : 'Enter your password' }}">
                                <button type="button" class="kian-toggle-pwd" id="kianTogglePwd" title="Show/Hide Password" aria-label="Toggle password visibility">
                                    <i class="fa fa-eye" id="kianTogglePwdIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="kian-error-msg"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="kian-form-row">
                            <label class="kian-checkbox-label" for="remember">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span>{{ app()->getLocale() == 'ar' ? 'تذكرني' : 'Remember Me' }}</span>
                            </label>

                            <a href="{{ route('password.request') }}" class="kian-forgot-link">
                                {{ app()->getLocale() == 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot Password?' }}
                            </a>
                        </div>

                        <button type="submit" class="kian-submit-btn">
                            <i class="fa fa-sign-in"></i>
                            <span>{{ app()->getLocale() == 'ar' ? 'دخول إلى الحساب' : 'Sign In' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('kianTogglePwd');
        const pwdInput = document.getElementById('x_password');
        const icon = document.getElementById('kianTogglePwdIcon');
        if (toggleBtn && pwdInput) {
            toggleBtn.addEventListener('click', function() {
                if (pwdInput.type === 'password') {
                    pwdInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    pwdInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        }
    });
</script>
@endsection
