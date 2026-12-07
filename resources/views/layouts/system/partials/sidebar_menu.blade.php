{{-- Admin sidebar menu (grouped) --}}
<ul id="sidebarnav">

    {{-- Dashboard --}}
    <li>
        <a class="waves-effect waves-dark" href="{{ route('admin.dashboard') }}" aria-expanded="false">
            <i class="fa fa-home"></i>
            <span class="hide-menu">{{ __('lang.dashboard') }}</span>
        </a>
    </li>

    {{-- Promo Codes Quick Access --}}
    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
            <i class="fa fa-ticket text-warning"></i>
            <span class="hide-menu font-weight-bold" style="color: #f59e0b;">أكواد الخصم (Promo Codes)</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            <li><a href="{{ route('admin.promo_codes.index') }}"><i class="fa fa-tags"></i> كل أكواد الخصم</a></li>
            <li><a href="{{ route('admin.promo_codes.create') }}"><i class="fa fa-plus-circle"></i> إضافة كود خصم جديد</a></li>
            <li><a href="{{ route('admin.promo_codes.report') }}"><i class="fa fa-bar-chart"></i> تقرير الاستخدامات الشامل</a></li>
        </ul>
    </li>

    @if($user->type == 3 && $user->id != 1)
        <li>
            <a class="waves-effect waves-dark" href="{{ route('emp_reports.index') }}" aria-expanded="false">
                <i class="fa fa-edit"></i>
                <span class="hide-menu">{{ __('lang.Daily Report') }}</span>
            </a>
        </li>
    @endif

    {{-- ================= Customer service ================= --}}
    @php
        $hasAssignedCases = \App\Entities\Question::where('assigned_to', auth()->id())->exists();
        $showCustomerGroup = \Illuminate\Support\Facades\Gate::check('خدمة العملاء')
            || \Illuminate\Support\Facades\Gate::check('ادارة الدعم')
            || \Illuminate\Support\Facades\Gate::check('مشاكل السيستم')
            || \Illuminate\Support\Facades\Gate::check('اكواد التفعيل')
            || \Illuminate\Support\Facades\Gate::check('ادارة الفولورز')
            || $hasAssignedCases;
    @endphp
    @if($showCustomerGroup)
        <li class="nav-small-cap">
            <i class="mdi mdi-dots-horizontal"></i>
            <span class="hide-menu">{{ __('lang.menu_group_customer') }}</span>
        </li>
    @endif

    @if(\Illuminate\Support\Facades\Gate::check('خدمة العملاء') || \Illuminate\Support\Facades\Gate::check('ادارة الدعم') || $hasAssignedCases)
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-life-ring"></i>
                <span class="hide-menu">{{ __('lang.support_center') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('admin.support.dashboard') }}">{{ __('lang.dashboard') }}</a></li>
                <li><a href="{{ route('admin.support.index') }}">{{ __('lang.support_tickets') }}</a></li>
                <li><a href="{{ route('admin.support.index', ['status' => 'new']) }}">{{ __('lang.New') }}</a></li>
                <li><a href="{{ route('admin.support.legacy') }}">{{ __('lang.support_legacy_archive') }}</a></li>
                @can('ادارة الدعم')
                    <li><a href="{{ route('admin.support.settings') }}">{{ __('lang.support_settings') }}</a></li>
                @endcan
            </ul>
        </li>
    @endif

    @can('مشاكل السيستم')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-bug"></i>
                <span class="hide-menu">{{ __('lang.system_issues') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('be.system-issues.index') }}">{{ __('lang.all_issues') }}</a></li>
                <li><a href="{{ route('be.system-issues.refund-users') }}">{{ __('lang.refund_users_issues') }}</a></li>
                <li><a href="{{ route('be.system-issues.index', ['status' => 'new']) }}">{{ __('lang.new_issues') }}</a></li>
                <li><a href="{{ route('be.system-issues.index', ['status' => 'solved']) }}">{{ __('lang.solved_issues') }}</a></li>
                <li><a href="{{ route('be.system-issues.create') }}">{{ __('lang.add_new_issue') }}</a></li>
            </ul>
        </li>
    @endcan

    @can('اكواد التفعيل')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.mobile_verification') }}" aria-expanded="false">
                <i class="fa fa-mobile"></i>
                <span class="hide-menu">{{ __('lang.Mobile Verification') }}</span>
            </a>
        </li>
    @endcan

    @can('ادارة الفولورز')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-user-plus"></i>
                <span class="hide-menu">{{ __('lang.followers') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('admin.followers.index') }}">{{ __('lang.new') }}</a></li>
                <li><a href="{{ route('admin.followers.buyed') }}">{{ __('lang.buyed') }}</a></li>
                @can('منح الفولورز')
                    <li><a href="{{ route('admin.followers.grant') }}">{{ __('lang.grant_followers') }}</a></li>
                @endcan
                @can('تقرير الفولورز الممنوحة')
                    <li><a href="{{ route('admin.followers.granted') }}">{{ __('lang.granted_followers_report') }}</a></li>
                @endcan
                <li><a href="{{ route('admin.followers.import') }}">{{ __('lang.import_followers') }}</a></li>
            </ul>
        </li>
    @endcan

    {{-- ================= Users & compliance ================= --}}
    @php
        $showUsersGroup = \Illuminate\Support\Facades\Gate::check('العقود')
            || \Illuminate\Support\Facades\Gate::check('التسجيلات الصوتية')
            || \Illuminate\Support\Facades\Gate::check('ضمان الجودة')
            || \Illuminate\Support\Facades\Gate::check('الكارت الطبي');
    @endphp
    @if($showUsersGroup)
        <li class="nav-small-cap">
            <i class="mdi mdi-dots-horizontal"></i>
            <span class="hide-menu">{{ __('lang.menu_group_users') }}</span>
        </li>
    @endif

    @can('العقود')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-print"></i>
                <span class="hide-menu">{{ __('lang.contracts') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                @foreach(UserContractStatus as $i => $userStatus)
                    <li>
                        <a href="{{ route('admin.contracts.index', $i) }}">{{ __('lang.' . $userStatus) }}</a>
                    </li>
                @endforeach
            </ul>
        </li>
    @endcan

    @can('التسجيلات الصوتية')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-microphone"></i>
                <span class="hide-menu">{{ __('lang.UserRecording') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('admin.voice.missing') }}">{{ __('lang.new') }}</a></li>
                <li><a href="{{ route('admin.voice.index') }}">{{ __('lang.Done') }}</a></li>
                <li><a href="{{ route('admin.voice.archive') }}">{{ __('lang.voice_archive') }}</a></li>
                <li><a href="{{ route('admin.voice.old') }}">{{ __('lang.Old Users') }}</a></li>
            </ul>
        </li>
    @endcan

    @can('ضمان الجودة')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-check-circle"></i>
                <span class="hide-menu">{{ __('lang.quality_assurance') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('admin.qa.status', ['status' => 'new']) }}">{{ __('lang.qa_new_customers') }}</a></li>
                <li><a href="{{ route('admin.qa.status', ['status' => 'followup']) }}">{{ __('lang.qa_follow_up') }}</a></li>
                <li><a href="{{ route('admin.qa.status', ['status' => 'done']) }}">{{ __('lang.qa_done') }}</a></li>
                <li><a href="{{ route('admin.qa.status', ['status' => 'old']) }}">{{ __('lang.qa_old_customers') }}</a></li>
                <li><a href="{{ route('admin.qa.settings.index') }}">{{ __('lang.qa_settings') }}</a></li>
                <li><a href="{{ route('admin.qa.reports') }}">{{ __('lang.qa_reports') }}</a></li>
            </ul>
        </li>
    @endcan

    @can('الكارت الطبي')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-id-card"></i>
                <span class="hide-menu">{{ __('lang.medical_card') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('admin.med_card.new_users') }}">{{ __('lang.new') }}</a></li>
                <li><a href="{{ route('admin.med_card.activated_users') }}">{{ __('lang.activated') }}</a></li>
            </ul>
        </li>
    @endcan

    {{-- ================= Shop & orders ================= --}}
    <li class="nav-small-cap">
        <i class="mdi mdi-dots-horizontal"></i>
        <span class="hide-menu">{{ __('lang.menu_group_shop') }}</span>
    </li>

    @can('الاوردرات')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-shopping-cart"></i>
                <span class="hide-menu">{{ __('lang.orders') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                @foreach(OrderStatuses as $i => $orderStatus)
                    <li>
                        <a href="{{ route('shop.orders.index', $i) }}">{{ __('lang.' . $orderStatus) }}</a>
                    </li>
                @endforeach
            </ul>
        </li>
    @endcan

    @can('الاسترجاع')
    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
            <i class="fa fa-undo"></i>
            <span class="hide-menu">{{ __('lang.menu_refunds') }}</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            <li><a href="{{ route('admin.refund_users.index') }}">{{ __('lang.refund_users') }}</a></li>
            <li><a href="{{ route('admin.refunds.index') }}">{{ __('lang.refund') }}</a></li>
            <li><a href="{{ route('admin.refunds.monthly_profit_loss') }}">{{ __('lang.refund_monthly_pl') }}</a></li>
        </ul>
    </li>
    @endcan

    @can('ادارة المنتجات')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-cube"></i>
                <span class="hide-menu">{{ __('lang.products') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                @foreach(\App\Entities\Category::where('id', '>', 0)->get(['id', 'name']) as $category)
                    <li>
                        <a href="{{ route('admin.products.index', ['cat' => $category->id]) }}">
                            {{ getDataOfLang($category->name) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @endcan

    {{-- ================= Learning & events ================= --}}
    <li class="nav-small-cap">
        <i class="mdi mdi-dots-horizontal"></i>
        <span class="hide-menu">{{ __('lang.menu_group_learning') }}</span>
    </li>

    @can('الكورسات المسجلة')
    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
            <i class="fa fa-laptop"></i>
            <span class="hide-menu">{{ __('lang.recorded_courses') }}</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            <li><a href="{{ route('admin.recorded_courses.index') }}">{{ __('lang.recorded_courses') }}</a></li>
            <li><a href="{{ route('admin.recorded_courses.users') }}">{{ __('lang.users') }}</a></li>
        </ul>
    </li>
    @endcan

    @can('الكورسات')
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-mortar-board"></i>
                <span class="hide-menu">{{ __('lang.courses') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('admin.user_course.new_users') }}">{{ __('lang.new') }}</a></li>
                <li><a href="{{ route('admin.user_course.activated_users', ['status' => 1]) }}">{{ __('lang.preparing_group') }}</a></li>
                <li><a href="{{ route('admin.user_course.activated_users', ['status' => 2]) }}">{{ __('lang.started') }}</a></li>
                <li><a href="{{ route('admin.user_course.activated_users', ['status' => 3]) }}">{{ __('lang.finished') }}</a></li>
                <li><a href="{{ route('admin.course_group.index') }}">{{ __('lang.groups') }}</a></li>
            </ul>
        </li>
    @endcan

    @can('الفعاليات')
    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
            <i class="fa fa-calendar"></i>
            <span class="hide-menu">{{ __('lang.events') }}</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            <li><a href="{{ route('admin.events.index') }}">{{ __('lang.all_events') }}</a></li>
            <li><a href="{{ route('admin.events.create') }}">{{ __('lang.create_event') }}</a></li>
            <li><a href="{{ route('admin.events.registrations') }}">{{ __('lang.event_registrations') }}</a></li>
            <li><a href="{{ route('admin.events.payments.index') }}">{{ __('lang.all_payments') }}</a></li>
            <li><a href="{{ route('admin.events.reports.tshirt') }}">{{ __('lang.tshirt_report') }}</a></li>
            <li><a href="{{ route('admin.events.reports.late_payments') }}">{{ __('lang.late_payments_report') }}</a></li>
            <li><a href="{{ route('admin.events.refunds.index') }}">{{ __('lang.refund_requests') }}</a></li>
        </ul>
    </li>
    @endcan

    {{-- ================= Finance ================= --}}
    @php
        $showFinanceGroup = \Illuminate\Support\Facades\Gate::check('ادارة المصروفات')
            || \Illuminate\Support\Facades\Gate::check('الايداعات')
            || \Illuminate\Support\Facades\Gate::check('سحب العمولات')
            || \Illuminate\Support\Facades\Gate::check('الاقساط')
            || \Illuminate\Support\Facades\Gate::check('اصدار الشيكات');
    @endphp
    @if($showFinanceGroup)
        <li class="nav-small-cap">
            <i class="mdi mdi-dots-horizontal"></i>
            <span class="hide-menu">{{ __('lang.menu_group_finance') }}</span>
        </li>
    @endif

    @can('ادارة المصروفات')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.expenses.index') }}" aria-expanded="false">
                <i class="fa fa-coins"></i>
                <span class="hide-menu">{{ __('lang.Expenses') }}</span>
            </a>
        </li>
    @endcan

    @can('ادارة التحويلات')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.transfers.index') }}" aria-expanded="false">
                <i class="fa fa-exchange"></i>
                <span class="hide-menu">{{ __('lang.transfers_management') }}</span>
            </a>
        </li>
    @endcan

    @can('الايداعات')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.deposits') }}" aria-expanded="false">
                <i class="fa fa-plus-circle"></i>
                <span class="hide-menu">{{ __('lang.deposits') }}</span>
            </a>
        </li>
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.fawaterk.index') }}" aria-expanded="false">
                <i class="fa fa-credit-card"></i>
                <span class="hide-menu">{{ __('lang.fawaterk_payments') }}</span>
            </a>
        </li>
    @endcan

    @can('سحب العمولات')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.withdraws') }}" aria-expanded="false">
                <i class="fa fa-minus-circle"></i>
                <span class="hide-menu">{{ __('lang.withdraw_commissions') }}</span>
            </a>
        </li>
    @endcan

    @can('الاقساط')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('Finance.installment.index') }}" aria-expanded="false">
                <i class="fa fa-calendar"></i>
                <span class="hide-menu">{{ __('lang.installments') }}</span>
            </a>
        </li>
    @endcan

    @can('اصدار الشيكات')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('super_admin.checks.index') }}" aria-expanded="false">
                <i class="fa fa-money"></i>
                <span class="hide-menu">{{ __('lang.checks') }}</span>
            </a>
        </li>
    @endcan

    {{-- ================= Marketing ================= --}}
    @php
        $showMarketingGroup = \Illuminate\Support\Facades\Gate::check('البروموهات') || \Illuminate\Support\Facades\Gate::check('ادارة المنتجات');
    @endphp
    @if($showMarketingGroup)
        <li class="nav-small-cap">
            <i class="mdi mdi-dots-horizontal"></i>
            <span class="hide-menu">{{ __('lang.menu_group_marketing') }}</span>
        </li>
    @endif

    @can('البروموهات')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.promo.index') }}" aria-expanded="false">
                <i class="fa fa-tags"></i>
                <span class="hide-menu">{{ __('lang.promos') }}</span>
            </a>
        </li>
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.binary_promo.edit') }}" aria-expanded="false">
                <i class="fa fa-percent"></i>
                <span class="hide-menu">{{ __('lang.binary_promo') }}</span>
            </a>
        </li>
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.three_dim_direct_promo.edit') }}" aria-expanded="false">
                <i class="fa fa-sitemap"></i>
                <span class="hide-menu">{{ __('lang.three_dim_direct_promo') }}</span>
            </a>
        </li>
    @endcan

    @can('ادارة المنتجات')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.product_promotions.index') }}" aria-expanded="false">
                <i class="fa fa-gift"></i>
                <span class="hide-menu">{{ __('lang.product_promotions') }}</span>
            </a>
        </li>
    @endcan

    {{-- ================= Configuration ================= --}}
    <li class="nav-devider"></li>
    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
            <i class="ti-settings"></i>
            <span class="hide-menu">{{ __('lang.Configuration') }}</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            @if(Auth::id() == ADMINUID)
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.payment_settings.index') }}">
                        {{ __('lang.payment_settings') }}
                    </a>
                </li>
            @endif
            @can('رفع الصور')
                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)">
                        {{ __('lang.images') }}
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        @foreach(GalleryTypes as $i => $galleryType)
                            <li>
                                <a style="color: green;" href="{{ route('admin.images.index', $i) }}">
                                    @lang('lang.' . $galleryType)
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endcan
            @can('محتوى الموقع')
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.contents.index') }}">
                        {{ __('lang.website_content') }}
                    </a>
                </li>
            @endcan
            @can('التصنيفات')
            <li>
                <a href="{{ route('admin.categories.index') }}">{{ __('lang.categories') }}</a>
            </li>
            @endcan
        </ul>
    </li>

    {{-- ================= Administration ================= --}}
    @php
        $showAdminGroup = \Illuminate\Support\Facades\Gate::check('تقارير الموظفين')
            || \Illuminate\Support\Facades\Gate::check('المستخدمين')
            || \Illuminate\Support\Facades\Gate::check('جروبات الرسائل')
            || \Illuminate\Support\Facades\Gate::check('الفرق')
            || \Illuminate\Support\Facades\Gate::check('ادارة الموظفين');
    @endphp
    @if($showAdminGroup)
        <li class="nav-small-cap">
            <i class="mdi mdi-dots-horizontal"></i>
            <span class="hide-menu">{{ __('lang.menu_group_admin') }}</span>
        </li>
    @endif

    @can('ادارة الموظفين')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.employee.index') }}" aria-expanded="false">
                <i class="fa fa-user"></i>
                <span class="hide-menu">{{ __('lang.Employees') }}</span>
            </a>
        </li>
    @endcan

    @can('تقارير الموظفين')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('reports.emp_reports') }}" aria-expanded="false">
                <i class="fa fa-file-text"></i>
                <span class="hide-menu">{{ __('lang.Daily Report') }}</span>
            </a>
        </li>
    @endcan

    @can('الفرق')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.teams') }}" aria-expanded="false">
                <i class="fa fa-sitemap"></i>
                <span class="hide-menu">{{ __('lang.team') }}</span>
            </a>
        </li>
    @endcan

    @can('المستخدمين')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('users_admin.index') }}" aria-expanded="false">
                <i class="fa fa-users"></i>
                <span class="hide-menu">{{ __('lang.users') }}</span>
            </a>
        </li>
        <li>
            <a class="waves-effect waves-dark" href="{{ route('users_admin.transferred') }}" aria-expanded="false">
                <i class="fa fa-exchange"></i>
                <span class="hide-menu">{{ __('lang.transferred_users') }}</span>
            </a>
        </li>
        <li>
            <a class="waves-effect waves-dark" href="{{ route('users_admin.blocked') }}" aria-expanded="false">
                <i class="fa fa-ban"></i>
                <span class="hide-menu">{{ __('lang.blocked_users_manage') }}</span>
            </a>
        </li>
    @endcan

    @can('جروبات الرسائل')
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.user.groups.index') }}" aria-expanded="false">
                <i class="fa fa-th"></i>
                <span class="hide-menu">{{ __('lang.groups') }}</span>
            </a>
        </li>
        <li>
            <a class="waves-effect waves-dark" href="{{ route('admin.bulk.groups.index') }}" aria-expanded="false">
                <i class="fa fa-envelope"></i>
                <span class="hide-menu">{{ __('lang.Mobile groups') }}</span>
            </a>
        </li>
    @endcan

    <li>
        <a class="waves-effect waves-dark" href="{{ route('admin.reports.negative_bv') }}" aria-expanded="false">
            <i class="fa fa-exclamation-triangle"></i>
            <span class="hide-menu">{{ __('lang.MinusCV') }}</span>
        </a>
    </li>

    {{-- ================= Reports ================= --}}
    <li class="nav-small-cap">
        <i class="mdi mdi-dots-horizontal"></i>
        <span class="hide-menu">{{ __('lang.menu_group_reports') }}</span>
    </li>

    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
            <i class="ti-stats-up"></i>
            <span class="hide-menu">{{ __('lang.menu_reports_ops') }}</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            @can('اصدار الشيكات')
                <li>
                    <a class="waves-effect waves-dark text-success" href="{{ route('reports.saving') }}">
                        {{ __('lang.Saving Report') }}
                    </a>
                </li>
            @endcan
            @can('التقرير الاسبوعي')
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.weekly') }}">
                        {{ __('lang.Weekly Report') }}
                    </a>
                </li>
            @endcan
            @can('تقرير الشيكات')
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.checks') }}">
                        {{ __('lang.checks') }}
                    </a>
                </li>
            @endcan
            @can('المستخدمين')
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.users.binary_check') }}">
                        {{ __('lang.users_binary_check_report') }}
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark text-danger" href="{{ route('admin.reports.annual_expired_users') }}">
                        {{ __('lang.annual_expired_users_report') }}
                    </a>
                </li>
            @endcan
            @can('تقرير البلدينج')
                <li>
                    <a class="waves-effect waves-dark" href="javascript:void(0)">
                        {{ __('lang.matching_bounce') }}
                    </a>
                </li>
            @endcan
        </ul>
    </li>

    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-university"></i>
                <span class="hide-menu">{{ __('lang.menu_reports_wallets') }}</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            @can('تقرير رصيد المشتريات')
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.sales') }}">
                        {{ __('lang.sales') }}
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.pc') }}">
                        {{ __('lang.purchase_credit') }}
                    </a>
                </li>
            @endcan
            @can('تقرير EC')
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.ec') }}">
                        {{ __('lang.ECoins') }}
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.holding_balances') }}">
                        {{ __('lang.holding_balances') }}
                    </a>
                </li>
            @endcan
            @can('تقرير رصيد المشتريات المنتهى الصلاحية')
                <li>
                    <a class="waves-effect waves-dark" href="{{ route('admin.reports.pc.users') }}">
                        {{ __('lang.expired_pc_users') }}
                    </a>
                </li>
            @endcan
        </ul>
    </li>

    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-pie-chart"></i>
                <span class="hide-menu">{{ __('lang.menu_reports_other') }}</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            @can('تقرير التصفير')
                <li>
                    <a class="waves-effect waves-dark text-danger" href="{{ route('admin.clearance.report') }}">
                        {{ __('lang.Clearance') }}
                    </a>
                </li>
            @endcan
            @can('تقرير مدفوعات التجديد السنوي')
                <li>
                    <a class="waves-effect waves-dark text-danger" href="{{ route('admin.reports.annual_expires') }}">
                        {{ __('lang.Annual Expire') }}
                    </a>
                </li>
            @endcan
            @can('تقرير مسحوبات المستخدمين المحظورين')
                <li>
                    <a class="waves-effect waves-dark text-danger" href="{{ route('admin.reports.blocked_users') }}">
                        {{ __('lang.Blocked Deducts') }}
                    </a>
                </li>
            @endcan
            @can('تقرير المخزن')
            <li>
                <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                    {{ __('lang.inventory') }}
                </a>
                <ul aria-expanded="false" class="collapse">
                    <li>
                        <a class="waves-effect waves-dark" href="{{ route('reports.inventory', ['hide' => 0]) }}">
                            <i class="fa fa-eye"></i> {{ __('lang.show') }}
                        </a>
                    </li>
                    <li>
                        <a class="waves-effect waves-dark" href="{{ route('reports.inventory', ['hide' => 1]) }}">
                            <i class="fa fa-eye-slash"></i> {{ __('lang.hide') }}
                        </a>
                    </li>
                    <li>
                        <a class="waves-effect waves-dark" href="{{ route('admin.reports.warehouse_inventory') }}">
                            <i class="fa fa-warehouse"></i> {{ __('lang.warehouse_inventory_report') }}
                        </a>
                    </li>
                </ul>
            </li>
            @endcan
            @can('تقرير فرق العمولات')
            <li>
                <a class="waves-effect waves-dark" href="{{ route('admin.reports.commission.discrepancy') }}">
                    {{ __('lang.commission.discrepancy') }}
                </a>
            </li>
            <li>
                <a class="waves-effect waves-dark" href="{{ route('admin.reports.commission.binary_extra') }}">
                    {{ __('lang.binary_extra_checks_report') }}
                </a>
            </li>
            @endcan
        </ul>
    </li>

    @can('ادارة المحافظ والبنوك')
        <li class="nav-small-cap">
            <i class="mdi mdi-dots-horizontal"></i>
            <span class="hide-menu">{{ __('lang.wallet_management') }}</span>
        </li>
        <li>
            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                <i class="fa fa-wallet"></i>
                <span class="hide-menu">{{ __('lang.wallet_management') }}</span>
            </a>
            <ul aria-expanded="false" class="collapse">
                <li><a href="{{ route('admin.wallets.dashboard') }}">{{ __('lang.wm_dashboard') }}</a></li>
                <li><a href="{{ route('admin.wallets.list') }}">{{ __('lang.wm_wallets') }}</a></li>
                <li><a href="{{ route('admin.wallets.income.create') }}">{{ __('lang.wm_income') }}</a></li>
                <li><a href="{{ route('admin.wallets.outcome.create') }}">{{ __('lang.wm_outcome') }}</a></li>
                <li><a href="{{ route('admin.wallets.report') }}">{{ __('lang.wm_report') }}</a></li>
            </ul>
        </li>
    @endcan

    <li class="nav-small-cap">
        <i class="mdi mdi-dots-horizontal"></i>
        <span class="hide-menu">الأسواق والدول والعملات</span>
    </li>
    <li>
        <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
            <i class="fa fa-globe"></i>
            <span class="hide-menu">إدارة الأسواق الإقليمية</span>
        </a>
        <ul aria-expanded="false" class="collapse">
            <li><a href="{{ route('admin.country_groups.index') }}"><i class="fa fa-object-group mr-1"></i> مجموعات الدول</a></li>
            <li><a href="{{ route('admin.country_groups.countries') }}"><i class="fa fa-flag mr-1"></i> توزيع وتفعيل الدول</a></li>
            <li><a href="{{ route('admin.currencies.index') }}"><i class="fa fa-money mr-1"></i> العملات وأسعار الصرف</a></li>
            <li><a href="{{ route('admin.commission_plans.index') }}"><i class="fa fa-sitemap mr-1"></i> خطط العمولات</a></li>
            <li><a href="{{ route('admin.regional_pricing.index') }}"><i class="fa fa-tags mr-1"></i> التسعير الإقليمي للباقات</a></li>
            <li><a href="{{ route('admin.user_transfers.index') }}"><i class="fa fa-exchange mr-1"></i> تحويل الأعضاء وتاريخ النقل</a></li>
            <li><a href="{{ route('admin.financial_audit.index') }}"><i class="fa fa-history mr-1"></i> سجل التدقيق المالي Audit Trail</a></li>
        </ul>
    </li>

</ul>
