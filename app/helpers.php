<?php


use App\Entities\User;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\Transaction;
use \App\Entities\ProductAttribute;
use Carbon\Carbon;
use \App\Entities\ProductVariationStock;
use Carbon\CarbonPeriod;
use App\Collections\NodesCollection;
use App\Entities\EsmcPackage;
use \App\Entities\Promo;
use App\Entities\BinaryPromo;
use App\Entities\CustomBinaryPromo;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Container\Container;
use Illuminate\Contracts\Bus\Dispatcher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Collection;

const BVActivationFee=30;
const RefundFeePercent = 25;
const UserContractStatus = array('New', 'Print', 'Receive', 'Problem', 'Old', 'Archive','return','withOut_Confession');
const SMS_Username = '99be9b80-6ffc-49b0-9707-d7a224cc9ac9';
const SMS_Password = '7b348c1d47f2a18b8f005dc04724acbfbb9e39f2de3c6effbc8ff0d6fc3a9510';
const SMS_Sender = '9e2ada4eed1993ec1ab26075d7f4819cec8e07643b9d8f3ad57c9b908cb28519';
const TEST_SMS_Sender = 'b611afb996655a94c8e942a823f1421de42bf8335d24ba1f84c437b2ab11ca27';
const Purchase = true;
const BuildingBonusStatus = false;
const DATE_FORMAT = 'Y-m-d';
const UPLOAD_URL = 'uploads';
const DirectCommissionPercent = 0.5;
const BuildingBonus = [
    2 => [15],
    3 => [15, 10],
    4 => [15, 10, 5],
    5 => [15, 10, 5, 5],
    6 => [15, 10, 5, 5, 5]

];
const TreeSkeleton = [

    2 => [1, 1],
    3 => [1, 2],
    4 => [2, 1],
    5 => [2, 2],
    6 => [3, 1],
    7 => [3, 2],
    8 => [4, 1],
    9 => [4, 2],
    10 => [5, 1],
    11 => [5, 2],
    12 => [6, 1],
    13 => [6, 2],
    14 => [7, 1],
    15 => [7, 2],
];
const CashBackMapAccordingNodesCount = [
    3 => 300,
    4 => 300,
    5 => 600,
    6 => 900,
    7 => 1500,
    8 => 1500,
    9 => 1800,
    10 => 2100,
    11 => 2700,
    12 => 3000,
    13 => 3900,
    14 => 4200,
    15 => 5100
];

/** Affecting key on the return transfer (user → 0) at checkout; label: استبدال الكاش باك */
const CASHBACK_REPLACE_RETURN_AFFECTING = 'cashback_discount';

/** Display label for cashback replacement transactions */
const CASHBACK_REPLACE_AFFECTING = 'استبدال الكاش باك';

if (!function_exists('cashback_replace_eligible')) {
    /**
     * New buyer eligible for cashback replacement: first order + inactive primary node.
     */
    function cashback_replace_eligible($user)
    {
        if (!$user) {
            return false;
        }
        $primary = $user->primaryNode ?: $user->PrimaryNode;
        if (!$primary) {
            return false;
        }
        if ((int) $primary->active !== 0) {
            return false;
        }
        return (int) $user->orders()->count() === 0;
    }
}

if (!function_exists('expected_cashback_from_bv')) {
    /**
     * Expected package cashback (EGP) from total CV/BV via agency count (BV / 30).
     * 90 CV → 3 agencies → 300 | 210 CV → 7 agencies → 1500
     */
    function expected_cashback_from_bv($bv)
    {
        $nodes = (int) floor(((float) $bv) / BVActivationFee);
        if ($nodes < 3) {
            return 0;
        }
        if ($nodes > 15) {
            $nodes = 15;
        }
        return (float) (CashBackMapAccordingNodesCount[$nodes] ?? 0);
    }
}

if (!function_exists('agencies_from_bv')) {
    /**
     * Agencies (nodes) that would be activated from BV.
     */
    function agencies_from_bv($bv)
    {
        return (int) floor(((float) $bv) / BVActivationFee);
    }
}

if (!function_exists('cashback_replace_outstanding_debt')) {
    /**
     * Outstanding EC debt from cashback replacement (user → system transfers).
     */
    function cashback_replace_outstanding_debt($user): float
    {
        if (!$user) {
            return 0.0;
        }

        $userId = is_object($user) ? (int) $user->id : (int) $user;

        return (float) Transaction::query()
            ->where('fromId', $userId)
            ->where('toId', 0)
            ->where('type', 1)
            ->where('affecting', CASHBACK_REPLACE_RETURN_AFFECTING)
            ->sum('cashAmount');
    }
}

if (!function_exists('cashback_replace_already_used')) {
    /**
     * User already used cashback replacement on a prior order.
     */
    function cashback_replace_already_used($user): bool
    {
        return cashback_replace_outstanding_debt($user) > 0;
    }
}

const PC_Expire_Months = 3;
const PC_BONUS_Expire_DAYS = 7;
const TIMEZONE = 'Africa/Cairo';
const GalleryTypes = array('product', 'slider');
const MedCardsStatus = array('new', 'pending', 'printing', 'sent', 'delivered');
const CourseStatus = array('new', 'preparing_group', 'started', 'finished');
const ProductTypes = array('product', 'pc_package', 'product_package');
const CategoryTypes = array('product', 'package');
const CategoryPcSituation = array('distribution', 'giver');
const DAYS_OF_WEEK = array('Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday');
const SuitHours = array('09 AM : 12 PM', '01 PM : 06 PM', '07 PM : 10 PM');
const PaymentMethods = array('ec', 'pc', 'fawaterk');

if (!function_exists('payment_method_settings')) {
    /**
     * Checkout payment method toggles from admin settings.
     */
    function payment_method_settings()
    {
        try {
            return \App\Entities\PaymentMethodSetting::current();
        } catch (\Throwable $e) {
            // Table may not exist yet — default both ON
            return (object) ['ec_enabled' => true, 'fawaterk_enabled' => true];
        }
    }
}

if (!function_exists('payment_ec_enabled')) {
    function payment_ec_enabled()
    {
        $s = payment_method_settings();
        return (bool) ($s->ec_enabled ?? true);
    }
}

if (!function_exists('payment_fawaterk_enabled')) {
    function payment_fawaterk_enabled()
    {
        $s = payment_method_settings();
        return (bool) ($s->fawaterk_enabled ?? true);
    }
}

if (!function_exists('payment_method_is_enabled')) {
    function payment_method_is_enabled($method)
    {
        if ($method === 'ec') {
            return payment_ec_enabled();
        }
        if ($method === 'fawaterk') {
            return payment_fawaterk_enabled();
        }
        // pc / coupon remain controlled elsewhere
        return true;
    }
}
const DepositTypes = array('pending', 'approved_and_got_amount', 'refused');
const CouponsStatuses = array('new', 'activated', 'Used');
const OrderStatuses = array(
    'Not_Delivered',
    'Pending',
    'Delivered',
    'Mistakes',
    'Archive');
const ExpenseCategories = array(
    1=>'MD',
    2=>'Salaries',
    3=>'Mobile Bill',
    4=>'Products',
    5=>'Studio',
    6=>'Transportation',
    7=>'Medical Card',
    8=>'Course',
    9=>'Shipping',
    10=>'Lawyer',
    11=>'Accountant',
    12=>'Events',
    13=>'Website',
    14=>'Office 1',
    15=>'Office 2',
    16=>'Social Media',
	17=>'support الفرق'
);
const QuestionCategories = array(
    'sales',
    'commissions',
    'orders',
    'complaints',
    'other',
    'courses'
);
const GENDERS = array(
    1 => ['ar' => 'ذكر', 'en' => 'male'],
    2 => ['ar' => 'انثى', 'en' => 'female']
);
Const TransactionTypes = [
    1 => 'direct_transfer',
    2 => 'added_to_network',
    3 => 'purchases',
    4 => 'activation',
    5 => 'checks',
    7 => 'bonuses',
    8 => 'direct_commission',
    9 => 'expired_em',
    11 => 'pc_redeem',
    12 => 'pc_purchases',
    31 => 'ds_purchases',
    20 => 'expired_pc',
    21 => 'installment',
    22 => 'matching_bonus',
    23 => 'Buy_Pc',
    25 => 'deposit'
];
Const BankTransactionTypes = [
    1 => 'direct_transfer',
    2 => 'added_to_network',
    3 => 'purchases',
    4 => 'activation',
    5 => 'checks',
    7 => 'bonuses',
    8 => 'direct_commission',
    9 => 'expired_em',
    11 => 'pc_redeem',
    12 => 'pc_purchases',
    31 => 'ds_purchases',
    20 => 'expired_pc',
    21 => 'installment',
    22 => 'matching_bonus',
    23 => 'Buy_Pc',
    25 => 'deposit'
];
const RELATIONS = array(
    ['ar' => 'اب', 'en' => 'father'],
    ['ar' => 'ام', 'en' => 'mother'],
    ['ar' => 'زوجة', 'en' => 'wife'],
    ['ar' => 'زوج', 'en' => 'husband'],
    ['ar' => 'ابن', 'en' => 'son'],
    ['ar' => 'ابنه', 'en' => 'daughter'],
    ['ar' => 'عم/خال', 'en' => 'uncle'],
    ['ar' => 'والد الاب', 'en' => 'grandfather'],
    ['ar' => 'والد الام', 'en' => 'grandmother'],
    ['ar' => 'اخ', 'en' => 'brother'],
    ['ar' => 'اخت', 'en' => 'sister'],
    ['ar' => 'صديق', 'en' => 'friend'],
    ['ar' => 'اخر', 'en' => 'Other'],
);
define('REGISTRATION', true);
define('SHOPPING', true);
define('NETWORK', true);
define('VERSION', 1.1);
const PATIENT_INITIAL_ATTACH_COUNT = 1;
const FollowerStatuses = [0 => 'new', 1 => 'call', 2 => 'followup', 3 => 'presentation', 4 => 'signup', 5 => 'delete'];
const BOOKING_STATUSES = [0 => 'Booked', 1 => 'Confirmed', 2 => 'No_Show', 3 => 'Attend', 4 => 'Blocked', 5 => 'Canceled', 6 => 'Served'];
const BOOKING_STATUSES_COLOR = [-1 => 'grey', 0 => 'gold', 1 => 'green', 2 => 'red', 3 => 'blue', 4 => 'black', 5 => 'maroon', 6 => 'saddlebrown'];
const TIME_UNITS = ['Hour', 'Day', 'Week', 'Month'];
const CONSULT_RECOMMENDATIONS = [0 => 'Normal', 1 => 'Need Follow Up', 2 => 'Referral To Hospital'];
const CONSULT_RECOMMENDATIONS_COLOR = [0 => 'BLACK', 1 => 'Need Follow Up', 2 => 'Referral To Hospital'];
const TRANSACTION_TYPES = [0 => 'CashIn', 1 => 'CashOut', 2 => 'Pay'];
const POSITIONS_LIMITED_EDIT_IDS = [2, 3];
const CUSTODY_SERVICE_TYPES = [5, 11];
const NURSING_SERVICES_IDS = [180];
const BMI_TYPES = ['bp', 'bmi', 'rbs'];
const SERVICES_TYPE_HAS_COST = [2];
const MAX_VACCINATION_DOSES_COUNT = 5;
const REF_PREFIX = 'r';
const FollowerPrice = 5;
const REPORT_PERMISSIONS_IDS = [27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 43];
const ADMINUID = 1;
const DB_HOST = '127.0.0.1', DB_USER = 'sql_kianorg_com', DB_PASS = '80029e496e04b', DB_NAME = 'sql_kianorg_com';
//const DB_HOST = '127.0.0.1', DB_USER = 'root', DB_PASS = '', DB_NAME = 'kian';
const ArabicDays = [
    1 => 'الاثنين',
    2 => 'الثلاثاء',
    3 => 'الاربعاء',
    4 => 'الخميس',
    5 => 'الجمعة',
    6 => 'السبت',
    0 => 'الاحد',
];
const AnnualRenewFees = 500;
const CustomerServiceStatuses = [-1=>'guest',0 => 'New', 1 => 'Done'];
function pc_expire_remain($user)
{
    // Voice Recording Notification

    // if (!$user->voiceRecording) {
    //     return '<h4 style="margin-top:15px" class="text-center bg-danger text-white"><a href="' . route('site.voice.index') . '" style="color:white;text-decoration:underline;">' . 'برجاء اتمام التسجيل الصوتي لتجنب وقف الحساب' . '</a></h4>';
    // }

    $remain = 0;
    $today = Carbon::now();
    $latest_card = $user->cards->last();
    if (!is_null($latest_card)) {
        $expire = Carbon::parse($latest_card->expiry_date);
        if($expire->isPast()){
            return '<h4 style="margin-top:15px" class="text-center bg-danger text-white">'.__('lang.PC Is Expired').'</h4>';
        }

        $diff = $today->diff($expire);
        if ($diff->days > 0) {
            $remain = $diff->days;
            return '<h4 style="margin-top:15px" class="text-center bg-warning">'.__('lang.PC Valid For ').$remain .' '. __('lang.Day').'</h4>';
        }else{
            return '<h4 style="margin-top:15px" class="text-center bg-danger text-white">'.__('lang.PC Is Expired').'</h4>';
        }
    }
    return $remain;


}
function convert_to_ar_num($text){
    $western_arabic = array('0','1','2','3','4','5','6','7','8','9');
    $eastern_arabic = array('٠','١','٢','٣','٤','٥','٦','٧','٨','٩');

    return str_replace($western_arabic,$eastern_arabic,$text);
}
function user_direct_2_ids($directs)
{
    $result = [];
    foreach ($directs as $direct) {
        $ids = $direct->directs->pluck('id')->toArray();
        $result = array_merge($result, $ids);
    }
    return $result;
}

function user_direct_3_ids($directs)
{
    $result = [];
    foreach ($directs as $direct) {
        //todo level 2
        $ids = $direct->directs->pluck('id')->toArray();
        //todo level 3
        $ids = User::whereIntegerInRaw('referrer_id', $ids)->pluck('id')->toArray();
        $result = array_merge($result, $ids);
    }
    return $result;
}
function user_direct_4_ids($directs)
{
    $result = [];
    foreach ($directs as $direct) {
        //todo level 2
        $ids = $direct->directs->pluck('id')->toArray();
        //todo level 3
        $ids = User::whereIntegerInRaw('referrer_id', $ids)->pluck('id')->toArray();
        //todo level 4
        $ids = User::whereIntegerInRaw('referrer_id', $ids)->pluck('id')->toArray();
        $result = array_merge($result, $ids);
    }
    return $result;
}
function user_direct_5_ids($directs)
{
    $result = [];
    foreach ($directs as $direct) {
        //todo level 2
        $ids = $direct->directs->pluck('id')->toArray();
        //todo level 3
        $ids = User::whereIntegerInRaw('referrer_id', $ids)->pluck('id')->toArray();
        //todo level 4
        $ids = User::whereIntegerInRaw('referrer_id', $ids)->pluck('id')->toArray();
        //todo level 5
        $ids = User::whereIntegerInRaw('referrer_id', $ids)->pluck('id')->toArray();
        $result = array_merge($result, $ids);
    }
    return $result;
}


function pay_annual_renew($user)
{
    $annual_renew_fees = calc_annual_renew($user);
    if ($user->balance('ec') < $annual_renew_fees) {
        return false;
    }
    if ($annual_renew_fees > 0) {
        addTransaction($user->id, 0, $annual_renew_fees, 0, 1, 0, 'annual_renew');
        addTransaction(0, $user->id, $annual_renew_fees, 0, 11, 0, 'annual_renew');
        $user->update(['annual_expired' => 0]);
    }
}

function annual_expired_pull_commissions()
{
    $yesterday = Carbon::now()->subHours(24);
    $all_checks = Transaction::whereHas('to', function ($q) {
        $q->where('annual_expired', 1)->orwhere('block', 1);
    })
        ->where('type', 5)
        ->where('timestamp', '>', $yesterday)
        ->get()->groupBy('toId');

    foreach ($all_checks as $user_id => $all_check) {
        $user = User::find($user_id);
        if ($user->block == 1) {
            $amount = $all_check->sum('cashAmount');
            $balance = $user->balance('ec');
            $amount = ($balance < $amount) ? $balance : $amount;
            if ($amount > 0) {
                addTransaction($user->id, 0, $amount, 0, 1, null, 'block');
            }
        } elseif ($user->annual_expired == 1) {
            $amount = $all_check->sum('cashAmount');
            $balance = $user->balance('ec');
            $amount = ($balance < $amount) ? $balance : $amount;
            if ($amount > 0) {
                addTransaction($user->id, 0, $amount, 0, 1, null, 'annual_expired');
            }
        }
    }
}

function calc_annual_renew($user)
{
    return ($user->nodes()->active()->count() * AnnualRenewFees);
}

function user_owes_annual_renew($user): bool
{
    static $cache = [];

    $userId = is_object($user) ? $user->id : (int) $user;
    if (array_key_exists($userId, $cache)) {
        return $cache[$userId];
    }

    if (!is_object($user)) {
        $user = \App\Entities\User::find($userId, ['id', 'created_at']);
    }
    if (!$user) {
        return $cache[$userId] = false;
    }

    $summary = annual_renew_due_summary_for_user($user);
    $cache[$userId] = ($summary['years_need_renew'] > 0 && $summary['active_nodes'] > 0);

    return $cache[$userId];
}

/**
 * Years overdue and total renewal amount for a user (same rules as check_annual_renew_remaining).
 *
 * @param User $user
 * @param int|null $annualPays
 * @param int|null $activeNodes
 * @param Carbon|null $now
 * @return array{
 *   years_since_registration:int,
 *   annual_pays:int,
 *   years_need_renew:int,
 *   renewal_fee_per_year:float,
 *   due_amount:float,
 *   active_nodes:int
 * }
 */
function annual_renew_due_summary_for_user($user, $annualPays = null, $activeNodes = null, $now = null): array
{
    $now = $now ?? Carbon::now();
    $creationDate = Carbon::parse($user->created_at);
    $yearsSinceRegistration = (int) intval($now->diffInDays($creationDate) / 365);

    if ($annualPays === null) {
        $annualPays = Transaction::where('fromId', $user->id)->where('affecting', 'annual_renew')->count();
    }
    if ($activeNodes === null) {
        $activeNodes = $user->nodes()->active()->count();
    }

    $yearsNeedRenew = max(0, $yearsSinceRegistration - (int) $annualPays);
    $renewalFeePerYear = (float) ((int) $activeNodes * AnnualRenewFees);
    $dueAmount = (float) ($yearsNeedRenew * $renewalFeePerYear);

    return [
        'years_since_registration' => $yearsSinceRegistration,
        'annual_pays' => (int) $annualPays,
        'years_need_renew' => $yearsNeedRenew,
        'renewal_fee_per_year' => $renewalFeePerYear,
        'due_amount' => $dueAmount,
        'active_nodes' => (int) $activeNodes,
    ];
}

function check_balance_for_annual_renew($user)
{
    $creation_date = Carbon::parse($user->created_at);
    $now = Carbon::now();
    $annual_pays = Transaction::where('fromId', $user->id)->where('affecting', 'annual_renew')->count();
    $diff = intval($now->diffInDays($creation_date) / 365);
    if ($annual_pays < $diff) {
        $annual_renew_fees = calc_annual_renew($user);
        $balance = $user->balance('ec');
        $needsRenew = $annual_renew_fees > 0 && $balance >= 0;
    }
}

function check_annual_renew_remaining($user, $withButton = false)
{
    $summary = annual_renew_due_summary_for_user($user);
    $creation_date = Carbon::parse($user->created_at);
    $annual_due_fees = $summary['renewal_fee_per_year'];
    $total_due_amount = $summary['due_amount'];
    $years_need_renew = $summary['years_need_renew'];
    $annual_pays = $summary['annual_pays'];
    $balance = $user->balance('ec');
    $due = $years_need_renew > 0;
    $hasEnoughBalance = $due && $annual_due_fees > 0 && $balance >= $annual_due_fees && AnnualRenewFees && $summary['active_nodes'] > 0;

    if ($due) {
        $dueAmountText = number_format($total_due_amount, 0);
        if ($years_need_renew > 1) {
            $dueAmountText .= ' (' . number_format($annual_due_fees, 0) . ' جنيه × ' . $years_need_renew . ' سنوات)';
        }

        $text = '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 bg-danger text-center text-white" style="padding: 5px"> الحساب غير صالح برجاء توفير رسوم التجديد السنوى فى حسابك ' .
            $dueAmountText .
            ' جنيه ' .
            '</div>';

        if ($withButton && $hasEnoughBalance) {
            $form = '<form method="POST" action="' . route('site.bank.annual_renew') . '">'
                . csrf_field()
                . '<button type="submit" class="btn btn-warning btn-block" style="margin-top:5px">تجديد سنوى</button>'
                . '</form>';
            $text .= $form;
        }
    } else {
        $due_date = $creation_date->addYears(($annual_pays + 1))->format('d/m/Y');
        $text = '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 bg-success text-center text-white" style="padding: 5px">'
            . ' لتجنب تعليق الحساب برجاء توفير رسوم التجديد السنوى ' . number_format($annual_due_fees, 0) . ' جنيه فى حسابك قبل تاريخ '
            . $due_date .
            '</div>';
    }

    return $text;
}

function pc_balance_from_packages()
{
    $user = Auth::user();
    $pc_in = Transaction::where('toId', $user->id)->where('type', 11)->whereNotNull('affecting')->sum('cashAmount');
    $pc_out = Transaction::where('fromId', $user->id)->where('type', 12)->sum('cashAmount');
    return $pc_in - $pc_out;
}

function verify_pin_exist()
{
    $user = Auth::user();
    if (is_null($user->pin)) {
        return false;
    }
    return true;
}

function NewWeeklyCommission($node, $bv, $simulate = false)
{
    $data = [];
    $totals = [
        'e-money' => 0,
        'cash' => 0,
        'cycle' => 0,
        'flash' => 0,
        'processed' => 0,
        'rejected' => 0,
        'earned' => 0,
        'error' => 0
    ];
    # Just to make sure
//        if ($bv && $bv->bv_left >= 10 && $bv->bv_right >= 10) {
    if ($bv) {
        $totals['processed']++;


        $plan = $node->plan;

        $pastPaychecks = $node->getChecksCount();

        $complimentaryChecks = $node->getChecksCount('complimentary');

        $maxOut = $node->max_out;

        $binaryCheckCashAmount = get_user_binary_check_amount($node->user);

        $data['uid'] = ['name' => 'User Id', 'value' => $node->uid];
        $data['name'] = ['name' => 'Full Name', 'value' => $node->user->fullname];
        $data['node_name'] = ['name' => 'Node Name', 'value' => '00' . $node->name];
        $data['node_id'] = ['name' => 'Node ID', 'value' => $node->id];
        $data['plan_name'] = ['name' => 'Plan', 'value' => $plan['name']];
        $data['check_value'] = ['name' => 'Check Value', 'value' => $binaryCheckCashAmount];
        $data['plan_check_value'] = ['name' => 'Plan default check value', 'value' => $plan['check_value']];
        $data['team_id'] = ['name' => 'Team ID', 'value' => $node->user->team_id];
        $data['node_active_type'] = ['name' => 'Node Activation Type', 'value' => $node->active];
        $data['node_maxout'] = ['name' => 'Node MaxOut', 'value' => $maxOut];

        $data['node_bv_after_active'] = ['name' => 'Current BV', 'value' => $bv->toArray()];

        if ($complimentaryChecks > 0)
            $data['checks_comp'] = ['name' => 'Complimentary checks', 'value' => $complimentaryChecks];

        $comp_bv = $bv;

//            $comp_bv->bv_left = $comp_bv->bv_left + ($complimentaryChecks * 10);
//            $comp_bv->bv_right = $comp_bv->bv_right + ($complimentaryChecks * 10);

        if ($complimentaryChecks > 0)
            $data['node_bv_after_complimentary'] = ['name' => 'BV After Complimentary', 'value' => $comp_bv->toArray()];

        $numChecks = calculateChecks($comp_bv, $node->bv_balance);

        $checksToSend = $numChecks;

        $data['checks_total'] = ['name' => 'Total checks', 'value' => $numChecks + $pastPaychecks];
        $data['checks_past'] = ['name' => 'Past checks', 'value' => $pastPaychecks];
        $data['checks_before_max'] = ['name' => 'Checks before Max', 'value' => $checksToSend];

        if ($maxOut <= $checksToSend) {
            $data['hit_maxout'] = ['name' => 'User hit MaxOut', 'value' => null];
            $data['checks_maxout'] = ['name' => 'Flashes', 'value' => ($checksToSend - $maxOut)];
        }

        if ($checksToSend < 0) {
            $totals['error']++;
            $data['has_error'] = ['name' => 'Error!!', 'value' => null, 'class' => 'alert-danger'];

        } elseif ($checksToSend > 0) {
            $data['has_checks'] = ['name' => 'Has Checks!', 'value' => null, 'class' => 'alert-success'];
            $totals['earned']++;
        }

        $em = 0;
        $cyc = 0;
        $flash = 0;
        $all_b_time = microtime(true);

        for ($j = 1; $j <= $checksToSend; $j++) {
            $checkType = 2;

            if ($plan['cycles'] && $this->checkCycle($pastPaychecks + $j) == "true") {
                $checkType = 3;
            }

            if ($j > $maxOut)
                $checkType = 10;


            if (!$simulate) {

//                    $b_time = microtime(true);
                sendCommission($node->uid, $checkType, $node->id, $binaryCheckCashAmount);
//                    $a_time = microtime(true);

//                    $e_time = $a_time - $b_time;
//                    $data['insert_time_'.$j] = ['name' => 'Insert Time '.$j, 'value' => $e_time . " seconds"];

            }


            if ($checkType == 2) {
                $em++;
                $totals['e-money']++;
                $totals['cash'] += $binaryCheckCashAmount;
            } elseif ($checkType == 3) {
                $cyc++;
                $totals['cycle']++;
            } elseif ($checkType == 10) {
                $flash++;
                $totals['flash']++;
            }

        }
        $all_a_time = microtime(true);
        $all_e_time = $all_a_time - $all_b_time;

        $data['insert_time'] = ['name' => 'Insert Time', 'value' => $all_e_time . " seconds"];

        if ($em > 0) {
            $data['em_sent'] = ['name' => 'E-Money Checks', 'value' => $em];
            $totalEm = $binaryCheckCashAmount * $em;
            $data['em_sent_cash'] = ['name' => 'E-Money Checks Value', 'value' => $totalEm];

            if (!$simulate && $totalEm > 0) {
                //checkInstallment($node->user, $totalEm);
            }

        }
        if ($cyc > 0)
            $data['cycle_sent'] = ['name' => 'Cycle Checks', 'value' => $cyc];
        if ($flash > 0)
            $data['flash_sent'] = ['name' => 'Flash Checks', 'value' => $flash];

        if ($numChecks > 0) {
            $bv->bv_left = $bv->bv_left - ($numChecks * $node->bv_balance);
            $bv->bv_right = $bv->bv_right - ($numChecks * $node->bv_balance);

            if ($bv->bv_left < 0 || $bv->bv_right < 0)
                $data['negative_bv'] = ['name' => '--Negative BV--', 'value' => null, 'class' => 'alert-danger'];

            if (!$simulate)
                $bv->save();

            $data['new_bv'] = ['name' => 'New BV', 'value' => $bv->toArray()];
        }
    } else {

        $totals['rejected']++;
        $data['uid'] = ['name' => 'User Id', 'value' => $node['uid']];

        $data['node_bv_after_active'] = ['name' => 'Current BV', 'value' => $bv->toArray()];
        $data['name'] = ['name' => 'Full Name', 'value' => $node['fullname']];

        $totals['error']++;
        $data['has_error'] = ['name' => 'Rejected!', 'value' => null, 'class' => 'alert-danger'];

    }
    return [$data, $totals];
}

function checkInstallment($user, $amount)
{
    if ($user->hasActiveInstallments() && $user->annual_expired == 0 && $user->block == 0) {
        $user->installments()
            ->active()
            ->unpaid()->first()
            ->deductFromAmount($amount);
    } elseif ($user->annual_expired == 1) {
        addTransaction($user->id, 0, $amount, 0, 1, null, 'annual_expired');
    } elseif ($user->block == 1) {
        addTransaction($user->id, 0, $amount, 0, 1, null, 'blocked');
    }

}

/**
 * Whether commission clawback should be skipped for this user when removing an order item.
 */
function should_exclude_user_from_commission_clawback($user, $orderDate): bool
{
    if (!is_object($user)) {
        $user = User::find($user, ['id', 'type', 'ref_id', 'block']);
    }
    if (!$user) {
        return true;
    }

    if ((int) $user->block === 1) {
        return true;
    }

    if ((int) $user->type === 3) {
        return true;
    }

    if ($user->ref_id && stripos((string) $user->ref_id, 'kian') !== false) {
        return true;
    }

    $orderDate = $orderDate instanceof Carbon ? $orderDate : Carbon::parse($orderDate);

    return !Transaction::where('toId', $user->id)
        ->whereIn('type', [5, 8])
        ->where('timestamp', '>', $orderDate)
        ->exists();
}

/**
 * If EC balance is negative, reduce pending holding balance (toId=-3) until balance reaches zero.
 * Any remaining deficit is transferred to the user with ref_id = 'refund'.
 */
function settle_negative_ec_from_holding_balance($user, $affecting = null): void
{
    if (!is_object($user)) {
        $user = User::find($user);
    }
    if (!$user) {
        return;
    }

    $deficit = abs(min(0, (float) $user->balance('ec')));
    if ($deficit <= 0) {
        return;
    }

    $holdingTransactions = Transaction::where('fromId', $user->id)
        ->where('toId', -3)
        ->where('type', 1)
        ->where('cashAmount', '>', 0)
        ->orderBy('affecting', 'asc')
        ->orderBy('timestamp', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    foreach ($holdingTransactions as $holding) {
        if ($deficit <= 0) {
            break;
        }

        $holdingAmount = (float) $holding->cashAmount;
        if ($holdingAmount <= $deficit) {
            $deficit -= $holdingAmount;
            $holding->delete();
        } else {
            $holding->cashAmount = $holdingAmount - $deficit;
            $holding->save();
            $deficit = 0;
        }
    }

    transfer_negative_ec_balance_to_refund_account($user, $affecting);
}

/**
 * After a buyer product refund: block the user, move remaining EC to admin (id=1), reset password & pin.
 */
function finalize_refunded_buyer($user, $affecting = null): void
{
    if (!is_object($user)) {
        $user = User::find($user);
    }
    if (!$user || (int) $user->id === 1) {
        return;
    }

    $affecting = $affecting ?? 'refund_finalize';

    $user->block = 1;
    $user->password = bcrypt(generateRandomString(12));
    $user->pin = bcrypt(generateRandomString(6));
    $user->save();

    $ecBalance = (float) $user->balance('ec');
    if ($ecBalance > 0) {
        addTransaction($user->id, 1, $ecBalance, 0, 1, null, $affecting);
    }
}

/**
 * Transfer any remaining negative EC balance to the system refund wallet (ref_id = 'refund').
 */
function transfer_negative_ec_balance_to_refund_account($user, $affecting = null): void
{
    if (!is_object($user)) {
        $user = User::find($user);
    }
    if (!$user) {
        return;
    }

    $deficit = abs(min(0, (float) $user->balance('ec')));
    if ($deficit <= 0) {
        return;
    }

    $refundAccount = User::where('ref_id', 'refund')->first(['id']);
    if (!$refundAccount || (int) $refundAccount->id === (int) $user->id) {
        return;
    }

    $affecting = $affecting ?? 'refund_clawback';

    addTransaction(0, $user->id, $deficit, 0, 25, null, $affecting);
    addTransaction($user->id, $refundAccount->id, $deficit, 0, 1, null, $affecting);
}

function sendCommission($toId, $checkType , $nodeId, $amount = null)
{

    $transType = 5;

    if ($checkType == 10) {
        $transType = 10;
        $amount = 0;
    }

    if ($checkType == 3)
        $amount = 0;

    if ($trans = addTransaction(0, $toId, $amount, 0, $transType, 0, $nodeId)) {
        if ($paycheckId = sendCheck($trans->id, $toId, $checkType)) {
            // Record in unified FinancialAuditTrail
            if ($amount > 0 && $checkType == 2) {
                try {
                    $beneficiary = \App\Entities\User::find($toId);
                    if ($beneficiary) {
                        $auditService = app(\App\Services\FinancialAuditService::class);
                        $auditService->recordBinaryCheck(
                            $beneficiary,
                            $nodeId,
                            1,
                            (float)$amount,
                            $trans->currency_code ?: 'EGP',
                            10.0,
                            $trans->commission_plan_id,
                            $trans->beneficiary_group_id,
                            (float)$trans->exchange_rate_to_egp,
                            (float)$trans->cash_amount_egp,
                            ['node_id' => $nodeId, 'check_type' => $checkType, 'paycheck_id' => is_object($paycheckId) ? $paycheckId->id : $paycheckId],
                            $trans->id
                        );
                    }
                } catch (\Throwable $e) {
                    // Graceful fallback
                }
            }
            return true;
        }
    } else {
        return false;
    }

}

function sendCheck($transId, $toId, $type = 0)
{
    $checkId = random_int(999, 9999);
    $paycheck = \App\Entities\Paycheck::create(['checkId' => $checkId, 'transId' => $transId, 'toId' => $toId, 'type' => $toId]);
    return $paycheck;
}

function addTransaction($fromId, $toId, $cashAmount, $BVAmount, $type, $category_id, $affecting)
{
    $transId = generateRandomString(10);
    $data = [
        'transId' => $transId,
        'fromId' => $fromId,
        'toId' => $toId,
        'BvAmount' => $BVAmount,
        'cashAmount' => $cashAmount,
        'type' => $type,
        'category_id' => $category_id,
        'affecting' => $affecting,
        'hide' => 0
    ];

    try {
        $beneficiaryUser = $toId ? \App\Entities\User::find($toId) : null;
        if ($beneficiaryUser) {
            $groupService = app(\App\Services\CountryGroupService::class);
            $currService = app(\App\Services\CurrencyService::class);
            $planService = app(\App\Services\CommissionPlanService::class);

            $group = $groupService->getUserCountryGroup($beneficiaryUser);
            $plan = $planService->getActivePlanForUser($beneficiaryUser);

            $currencyCode = $beneficiaryUser->effective_wallet_currency_code ?: ($group ? $group->effective_wallet_currency_code : 'EGP');
            $rateToEgp = 1.0;
            $curr = $currService->findByCode($currencyCode);
            if ($curr && (float)$curr->exchange_rate_to_egp > 0) {
                $rateToEgp = (float)$curr->exchange_rate_to_egp;
            }

            $data['currency_code'] = $currencyCode;
            $data['beneficiary_group_id'] = $group ? $group->id : null;
            $data['commission_plan_id'] = $plan ? $plan->id : null;
            $data['exchange_rate_to_egp'] = $rateToEgp;
            $data['cash_amount_egp'] = round((float)$cashAmount * $rateToEgp, 4);
        }
    } catch (\Throwable $e) {
        // Fallback gracefully
    }

    $trans = \App\Entities\Transaction::create($data);
    return $trans;
}

function calculateChecks($bv, $balance = 10)
{
    $left = $bv->bv_left;
    $right = $bv->bv_right;

    if ($left <= $right) {
        return floor($left / $balance);
    } else {
        return floor($right / $balance);
    }
}

function getPrimaryNode($uid)
{
    return \App\Entities\UserNode::where('uid', $uid)->where('type', 1)->first();
}

function getNthWeek($week = 0)
{
    $result = \App\Entities\Week::orderBy('id', 'desc')->limit($week)->get();
    return $result;
}

function usersWithChecks($week)
{

    $sql = "SELECT A.total_cash, users.id, users.ref_id, users.fullname, users.mobile, users.team_id, users.timestamp FROM `users` LEFT JOIN (SELECT SUM(`cashAmount`) as total_cash, toId FROM `transactions` WHERE transactions.`type` IN (5,7,8,22) AND transactions.timestamp BETWEEN '{$week['start_date']}' AND '{$week['end_date']}' GROUP BY toId) AS A ON A.toId = users.Id WHERE A.total_cash > 0 ORDER BY `A`.`total_cash` DESC";

    $result = DB::select(DB::raw($sql));
    return $result;
}

function getEmoneyBetweenDates($left, $right, $start_date , $end_date, $limit = 10000)
{
    $sql = "SELECT SUM(cashAmount) as total_cash, SUM(ABS(BvAmount)) as total_bv FROM `transactions`  JOIN `tree` ON uid = fromId WHERE tree.lft BETWEEN $left AND $right AND transactions.type = 3 AND tree.type = 1 AND `transactions`.`timestamp` BETWEEN '$start_date' AND '$end_date' LIMIT $limit";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function getUserBinaryBetweenDates($uid, $start_date, $end_date)
{

    $sql = "SELECT SUM(1) as total_checks, SUM(cashAmount) as total_cash FROM `paychecks` LEFT JOIN `transactions` ON `paychecks`.`transId` = `transactions`.`id` WHERE transactions.hide IN (0,2) AND `paychecks`.`toId` = '$uid' AND `paychecks`.`type`=2 AND transactions.timestamp BETWEEN '$start_date' AND '$end_date'";
    $result = DB::select(DB::raw($sql));


    return $result;

}

function getTotalPurchaseCredit($userId)
{
    if ($userId == ADMINUID)
        return "&infin;";
    else
        return $this->getTotalPurchaseMoneyReceived($userId)[0] - $this->getTotalPurchaseMoneySpent($userId)[0];
}

function getUserDirectBetweenDates($uid, $start_date, $end_date)
{

    $sql = "SELECT SUM(1) as total_checks, SUM(cashAmount) as total_cash FROM `transactions` WHERE transactions.hide =0 AND `transactions`.`toId` = '$uid' AND `transactions`.`type` IN (7,8,22) AND transactions.timestamp BETWEEN '$start_date' AND '$end_date'";
    $result = DB::select(DB::raw($sql));

    return $result[0];
}

function getCashCommissionGroup($uid, $limit = 1000)
{
    global $dbLink;
    $sql = "SELECT *, SUM(1) as checks_number, `paychecks`.`type` AS paycheck_type, `paychecks`.`timestamp` AS timestamp  FROM `paychecks` LEFT JOIN `transactions` ON `paychecks`.`transId` = `transactions`.`id` WHERE transactions.hide = 0 AND `paychecks`.`toId` = '$uid' AND `paychecks`.`type`=2 GROUP BY WEEK(`paychecks`.`timestamp`) ORDER BY `paychecks`.`id` DESC LIMIT $limit";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function getCashCommissionGroupAdmin($limit = 1000)
{
    global $dbLink;
    $sql = "SELECT *, SUM(1) as checks_number, `paychecks`.`type` AS paycheck_type, `paychecks`.`timestamp`  AS timestamp  FROM `paychecks` LEFT JOIN `transactions` ON `paychecks`.`transId` = `transactions`.`id` WHERE transactions.hide = 0 AND `paychecks`.`toId` != '25' AND `paychecks`.`type`=2 GROUP BY WEEK(`paychecks`.`timestamp`) ORDER BY `paychecks`.`id` DESC LIMIT $limit";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function getCashCommissionGroupbyMonth($uid, $limit = 1000)
{
    global $dbLink;
    $sql = "SELECT *, SUM(1) as checks_number, WEEK(`paychecks`.`timestamp`) as month, `paychecks`.`type` AS paycheck_type, CONVERT_TZ(`paychecks`.`timestamp`, '" . CURRENT_TZ . "','" . TZ . "') AS timestamp  FROM `paychecks` LEFT JOIN `transactions` ON `paychecks`.`transId` = `transactions`.`id` WHERE transactions.hide = 0 AND `paychecks`.`toId` = '$uid' AND `paychecks`.`type`=2 GROUP BY WEEK(`paychecks`.`timestamp`) ORDER BY `paychecks`.`timestamp` DESC LIMIT $limit";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function getAllWeeks()
{
    global $dbLink;
    $sql = "SELECT * FROM weeks ORDER BY `name` DESC";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function getAllWeeksLimit($limit = 20)
{

    $sql = "SELECT * FROM weeks ORDER BY `name` DESC LIMIT $limit";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function getEmoneySpentGroupbyMonthAdmin($limit = 1000)
{
    global $dbLink;
    $sql = "SELECT *, SUM(1) as total_trans_count, YEARWEEK(CONVERT_TZ(`transactions`.`timestamp`, '" . CURRENT_TZ . "','" . TZ . "') + INTERVAL 7 DAY,2) as week, SUM(BvAmount) as total_bv, SUM(cashAmount) as total_cash, CONVERT_TZ(`transactions`.`timestamp`, '" . CURRENT_TZ . "','" . TZ . "') AS timestamp  FROM `transactions` WHERE transactions.type = 3 AND transactions.`fromId` NOT IN(1107) GROUP BY YEARWEEK(CONVERT_TZ(`transactions`.`timestamp`, '" . CURRENT_TZ . "','" . TZ . "') - INTERVAL 2 DAY, 2) ORDER BY `transactions`.`timestamp` DESC LIMIT $limit";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function node_activate($user, $activation)
{
    $activatedNode = DB::transaction(function () use ($user, $activation) {
        $node = $activation['node'];
        $package = $activation['package'];
        $cost = $activation['cost'];

        // Activate Node
        $node->activate($package);

        $activation_id = $user->getTransactionIdByKey('activation');

        // Deduct Activation Fees
        addTransaction($user->id, 0, 0, $cost, $activation_id, null, $node->id);
        \App\Events\NodeActivated::dispatch($node, $activation['package']);

        return $node;
    });
}

function bulk_activate($user, $activation, $count, $user_nodes)
{
    for ($i = 1; $i <= $count; $i++) {
        $node = $user_nodes->where('name', $i)->first();
        if ($i != 1) {
            $node_pos = TreeSkeleton[$i];
            if (is_null($node)) {
                $node = \App\Entities\UserNode::create([
                    'uid' => $user->id,
                    'type' => 3,
                    'active' => $activation['package'],
                    'position' => $node_pos[1],
                    'name' => $i
                ]);
            } else {
                $node->update(['active' => $activation['package']]);
            }
            $node->bv()->create([
                'bv_left' => 0,
                'bv_right' => 0,
                'total_bv_left' => 0,
                'total_bv_right' => 0
            ]);

            $parentNode = \App\Entities\UserNode::where('uid', $user->id)->where('name', $node_pos[0])->first();
            $node->makeChildOf($parentNode);
        } else {
            $node->update(['active' => $activation['package']]);
        }
        $transId = generateRandomString(5);
        \App\Entities\Transaction::create(['transId' => $transId, 'fromId' => $user->id, 'toId' => 0, 'cashAmount' => 0, 'BvAmount' => $activation['cost'], 'type' => $activation['activation_id'], 'affecting' => $node->id, 'hide' => 0]);
        if ($i < 4) {
            \App\Events\NodeActivated::dispatch($node, $activation['package']);
        } else {
            // Fire Node Activated event.
            \App\Events\AddedTrackingCenter::dispatch($activation['cost'], $node, $activation['package']);
        }
    }
    fixBv($user->id);
}

function get_notes_title($type,$id){
    $title='';
    switch ($type){
        case 'user':{
           $item=User::find($id)->only(['fullname']);
           if(!is_null($item)){
               $title=$item->fullname.' ['.$item->fullname.' ] ';
           }
        }
        case 'contract':{
           $item=User::find($id)->only(['fullname']);

           if(!is_null($item)){
               $title=$item->fullname.' ['.$item['fullname'].' ] ';
           }
        }
        case 'order':{
           $item=Order::find($id)->with('user')->first()->only(['id','user_id']);
           if(!is_null($item)){
               $title=__('lang.order').' : '.$item->public_id.' <b>'.$item->user->fullname.' ['.$item->user->fullname.' ] '.'</b>';
           }
        }
    }
    return $title;
}
function show_pin_creation_form()
{
    $html = '<div class="modal-header" style="justify-content: unset;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 id="general_modal_title">' . __('lang.create your PinCode') . '</h4>
            </div>

            <div id="general_modal_body" class="modal-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="verify-pin">' . __('lang.PinCode') . '</label>
                            <input type="password" class="form-control" id="dialog-pin-code"
                                   name="pinCode" maxlength="6" placeholder="PIN" data-content="Your PIN Code"
                                   required>
                        </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="verify-pin">' . __('lang.PinCodeConfirm') . '</label>
                            <input type="password" class="form-control" id="dialog-pin-code"
                                   name="pinCode" maxlength="6" placeholder="PIN" data-content="Your PIN Code"
                                   required>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">' . __('lang.submit') . '</button>
            </div><script>$("#general_modal").modal("show");</script>';
    return json_encode($html);
}

function getTotalBvReceived($userId, $type)
{
    if ($type == 1 || $type == 3)
        $ids = implode(',', [3, 6]);
    else
        $ids = implode(',', [14, 6]);

    $sql = "SELECT SUM(`BvAmount`) as total FROM `transactions` WHERE `fromId` = '$userId' AND `type` IN ({$ids})";
    $result = DB::select(DB::raw($sql));

    if ($result[0]->total)
        return $result[0]->total;
    else
        return 0;
}

function available_followers($city_id, $governorate_id = null)
{
    $query = DB::table('followers')->where('buyed', 0)->where('city_id', $city_id);
    if ($governorate_id) {
        $query->where('governorate_id', $governorate_id);
    }
    return (int) $query->count();
}

function countNetwork($left, $right, $uid)
{

    $sql = "SELECT COUNT(1) as total_network FROM `tree` WHERE type=1 AND lft BETWEEN $left AND $right AND `uid` != $uid ";
    $result = DB::select(DB::raw($sql));
//    dd($result[0]->total_network );
    return $result[0]->total_network;
}

function account_summary($user, $week_count)
{
    # sales [amount - cv ]
    # commissions [binary - direct - bounce - matching]
    $user_directs = $user->directs;
    $weeks_last_3 = getNthWeek($week_count);
    $summary_headers = [

        "name",
        "start_date",
        "end_date",
        "orders_count",
        "orders_cash",
        "sales_cv",
        "direct_comm",
        "binary_comm",
        "matching_comm",
        "bounce_comm",
    ];
    //Todo get Weekly Sales For Account
    $weekly_activities = collect();
    foreach ($weeks_last_3 as $week) {

        $dates = [
            Carbon::parse($week['start_date'])->startOfDay(),
            Carbon::parse($week['end_date'])->endOfDay()->addHours(2)
        ];
        $orders = Transaction::where('type', 3)->whereIntegerInRaw('fromId', $user_directs->pluck('id')->toArray())->whereBetween('timestamp', $dates)->get();
        $sales_cash = $orders->sum('cashAmount');
        $sales_count = $orders->count();
        $sales_cv = abs($orders->sum('BvAmount'));

        $direct_comm = $user->direct_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');
        $binary_comm = $user->checks()->whereBetween('timestamp', $dates)->sum('cashAmount');
        $matching_comm = $user->matching_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');
        $bounce_comm = $user->bounce_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');

        $fin = array_merge($week->makeHidden(['id'])->toArray(), [
            'orders_count' => $sales_count, 'orders_cash' => $sales_cash, 'sales_cv' => $sales_cv,
            'direct_comm' => $direct_comm, 'binary_comm' => $binary_comm, 'matching_comm' => $matching_comm, 'bounce_comm' => $bounce_comm
        ]);
        $weekly_activities->push($fin);
    }
    return ['summary_headers' => $summary_headers, 'weekly_activities' => $weekly_activities];
}

/**
 * Sum of order CV (BV from order lines) for last calendar month, driven by direct-commission rows:
 * transactions type 8 (DC) with toId = $user and fromId in $user->directs(); each row's affecting is the order id.
 */
function get_user_directs_last_month_sales_cv($user, Carbon $lastMonthStart, Carbon $lastMonthEnd): float
{
    $directIds = $user->directs()->pluck('id');
    if ($directIds->isEmpty()) {
        return 0.0;
    }

    $orderIds = Transaction::query()
        ->where('type', 8)
        ->where('toId', $user->id)
        ->whereIn('fromId', $directIds)
        ->whereBetween('timestamp', [
            $lastMonthStart->toDateTimeString(),
            $lastMonthEnd->toDateTimeString(),
        ])
        ->whereNotNull('affecting')
        ->where('affecting', '>', 0)
        ->distinct()
        ->pluck('affecting')
        ->unique()
        ->values();

    if ($orderIds->isEmpty()) {
        return 0.0;
    }

    $sum = (float) (OrderItem::query()
        ->whereIn('order_id', $orderIds)
        ->selectRaw('COALESCE(SUM(bv * quantity), 0) as s')
        ->value('s') ?? 0.0);

    return abs($sum);
}

/**
 * Get current visitor or authenticated user's country group.
 */
if (!function_exists('current_country_group')) {
    function current_country_group() {
        try {
            return app(\App\Services\CountryGroupService::class)->getUserCountryGroup(auth()->user());
        } catch (\Throwable $e) {
            return null;
        }
    }
}

/**
 * Get current market trading currency code.
 */
if (!function_exists('current_currency_code')) {
    function current_currency_code() {
        $group = current_country_group();
        return $group ? $group->effective_currency_code : 'EGP';
    }
}

/**
 * Format localized price with currency code.
 */
if (!function_exists('format_localized_price')) {
    function format_localized_price($amount, $currency = null, $decimals = 2) {
        $curr = $currency ?: current_currency_code();
        return number_format((float)$amount, $decimals) . ' ' . $curr;
    }
}

/**
 * Get country flag emoji for country group.
 */
if (!function_exists('country_group_flag')) {
    function country_group_flag($group) {
        if (!$group) return '🌍';
        $code = strtolower(is_object($group) ? ($group->code ?? '') : (string)$group);
        $flags = [
            'egypt' => '🇪🇬',
            'eg' => '🇪🇬',
            'saudi' => '🇸🇦',
            'sa' => '🇸🇦',
            'uae' => '🇦🇪',
            'ae' => '🇦🇪',
            'kuwait' => '🇰🇼',
            'kw' => '🇰🇼',
            'qatar' => '🇶🇦',
            'qa' => '🇶🇦',
            'oman' => '🇴🇲',
            'om' => '🇴🇲',
            'bahrain' => '🇧🇭',
            'bh' => '🇧🇭',
            'jordan' => '🇯🇴',
            'jo' => '🇯🇴',
        ];
        return $flags[$code] ?? '🌍';
    }
}

/**
 * Context for current binary check amount.
 *
 * Rules:
 * - user must have active primary node, else amount = 0
 * - if user has valid custom_binary_promo, use it
 * - else if user registered in the current or previous calendar month (and has active primary), amount = 300 (new member; skips tier cache)
 * - else compute last calendar month CV from orders linked to DC (type 8, toId = user, fromId in directs; sum order line BV), compare to BinaryPromo tiers
 * - else fallback to default_check_amount
 *
 * @param User|int $user
 * @return array{
 *   user_id:int|null,
 *   amount:float,
 *   reason:string,
 *   matched_station:int|null,
 *   total_cv_last_month:float,
 *   directs_last_month_sales_cv:float,
 *   last_month_start:string,
 *   last_month_end:string,
 *   custom_expiry_date:string|null,
 *   tiers:array<int, array{station:int, condition:float, check_amount:float}>
 * }
 */
function get_user_binary_check_context($user)
{
    if (!($user instanceof User)) {
        $user = User::query()->find($user);
    }

    $now = Carbon::now(TIMEZONE);
    $lastMonthStart = (clone $now)->startOfMonth()->subMonth()->startOfDay();
    $lastMonthEnd = (clone $lastMonthStart)->endOfMonth()->endOfDay();
    $cacheMonthKey = $lastMonthStart->format('Y-m');

    if (!$user) {
        return [
            'user_id' => null,
            'amount' => 0.0,
            'reason' => 'user_not_found',
            'matched_station' => null,
            'total_cv_last_month' => 0.0,
            'directs_last_month_sales_cv' => 0.0,
            'last_month_start' => $lastMonthStart->toDateString(),
            'last_month_end' => $lastMonthEnd->toDateString(),
            'custom_expiry_date' => null,
            'tiers' => [],
        ];
    }

    $directsSalesCv = get_user_directs_last_month_sales_cv($user, $lastMonthStart, $lastMonthEnd);

    // Cache is month-scoped since CV window is last calendar month (suffix bumps when CV scope rules change).
    $cacheKey = "binary_check_context:{$user->id}:{$cacheMonthKey}:dir_cv_dc_orders_v1";

    // IMPORTANT: don't cache custom promo results; admins expect instant updates.
    $primary = $user->primaryNode;
    // Resolve plan tiers and parameters for this user's country group
    $planService = app(\App\Services\CommissionPlanService::class);
    $plan = $planService->getActivePlanForUser($user);

    if ($plan) {
        $defaultCheckAmount = (float) $plan->binary_default_check_amount;
        $newMemberCheckAmount = (float) $plan->binary_new_member_check_amount;
        $newMemberMonths = (int) ($plan->binary_new_member_months ?: 2);
        $tiers = [
            ['station' => 2, 'condition' => (float) $plan->binary_station_2_condition, 'check_amount' => (float) $plan->binary_station_2_check_amount],
            ['station' => 3, 'condition' => (float) $plan->binary_station_3_condition, 'check_amount' => (float) $plan->binary_station_3_check_amount],
            ['station' => 4, 'condition' => (float) $plan->binary_station_4_condition, 'check_amount' => (float) $plan->binary_station_4_check_amount],
            ['station' => 5, 'condition' => (float) $plan->binary_station_5_condition, 'check_amount' => (float) $plan->binary_station_5_check_amount],
        ];
    } else {
        $promo = BinaryPromo::settings();
        $defaultCheckAmount = (float) $promo->default_check_amount;
        $newMemberCheckAmount = 300.0;
        $newMemberMonths = 2;
        $tiers = [
            ['station' => 2, 'condition' => (float) $promo->station_2_condition, 'check_amount' => (float) $promo->station_2_check_amount],
            ['station' => 3, 'condition' => (float) $promo->station_3_condition, 'check_amount' => (float) $promo->station_3_check_amount],
            ['station' => 4, 'condition' => (float) $promo->station_4_condition, 'check_amount' => (float) $promo->station_4_check_amount],
            ['station' => 5, 'condition' => (float) $promo->station_5_condition, 'check_amount' => (float) $promo->station_5_check_amount],
        ];
    }

    usort($tiers, function ($a, $b) {
        return $b['condition'] <=> $a['condition'];
    });

    if ($primary && (int) $primary->active > 0) {
        $today = $now->toDateString();
        $custom = CustomBinaryPromo::query()
            ->where('user_id', $user->id)
            ->whereDate('expiry_date', '>=', $today)
            ->orderByDesc('expiry_date')
            ->orderByDesc('id')
            ->first();

        if ($custom) {
            return [
                'user_id' => (int) $user->id,
                'amount' => (float) $custom->check_amount,
                'reason' => 'custom_binary_promo',
                'matched_station' => null,
                'total_cv_last_month' => $directsSalesCv,
                'directs_last_month_sales_cv' => $directsSalesCv,
                'last_month_start' => $lastMonthStart->toDateString(),
                'last_month_end' => $lastMonthEnd->toDateString(),
                'custom_expiry_date' => (string) $custom->expiry_date,
                'tiers' => $tiers,
            ];
        }

        $regAt = $user->created_at ?? null;
        if ($regAt) {
            $reg = Carbon::parse($regAt)->timezone(TIMEZONE);
            $windowStart = (clone $now)->startOfMonth()->subMonths($newMemberMonths - 1)->startOfDay();
            $windowEnd = (clone $now)->endOfMonth()->endOfDay();
            if ($reg->greaterThanOrEqualTo($windowStart) && $reg->lessThanOrEqualTo($windowEnd)) {
                return [
                    'user_id' => (int) $user->id,
                    'amount' => $newMemberCheckAmount,
                    'reason' => 'new_member_binary_check',
                    'matched_station' => null,
                    'total_cv_last_month' => $directsSalesCv,
                    'directs_last_month_sales_cv' => $directsSalesCv,
                    'last_month_start' => $lastMonthStart->toDateString(),
                    'last_month_end' => $lastMonthEnd->toDateString(),
                    'custom_expiry_date' => null,
                    'tiers' => $tiers,
                ];
            }
        }
    }

    $cacheKey = "binary_check_context:{$user->id}:{$cacheMonthKey}:grp_{$user->country_group_id}:dir_cv_dc_orders_v1";

    return \Illuminate\Support\Facades\Cache::remember($cacheKey, 3600, function () use ($user, $tiers, $defaultCheckAmount, $directsSalesCv, $lastMonthStart, $lastMonthEnd) {
        $primary = $user->primaryNode;
        if (!$primary || (int) $primary->active <= 0) {
            return [
                'user_id' => (int) $user->id,
                'amount' => 0.0,
                'reason' => 'no_active_primary_node',
                'matched_station' => null,
                'total_cv_last_month' => $directsSalesCv,
                'directs_last_month_sales_cv' => $directsSalesCv,
                'last_month_start' => $lastMonthStart->toDateString(),
                'last_month_end' => $lastMonthEnd->toDateString(),
                'custom_expiry_date' => null,
                'tiers' => $tiers,
            ];
        }

        $totalCv = $directsSalesCv;

        foreach ($tiers as $tier) {
            if ($tier['condition'] > 0 && $totalCv >= $tier['condition']) {
                return [
                    'user_id' => (int) $user->id,
                    'amount' => (float) $tier['check_amount'],
                    'reason' => 'tier_by_last_month_cv',
                    'matched_station' => (int) $tier['station'],
                    'total_cv_last_month' => $totalCv,
                    'directs_last_month_sales_cv' => $directsSalesCv,
                    'last_month_start' => $lastMonthStart->toDateString(),
                    'last_month_end' => $lastMonthEnd->toDateString(),
                    'custom_expiry_date' => null,
                    'tiers' => $tiers,
                ];
            }
        }

        return [
            'user_id' => (int) $user->id,
            'amount' => $defaultCheckAmount,
            'reason' => 'default_check_amount',
            'matched_station' => null,
            'total_cv_last_month' => $totalCv,
            'directs_last_month_sales_cv' => $directsSalesCv,
            'last_month_start' => $lastMonthStart->toDateString(),
            'last_month_end' => $lastMonthEnd->toDateString(),
            'custom_expiry_date' => null,
            'tiers' => $tiers,
        ];
    });
}

/**
 * Current binary check amount only.
 *
 * @param User|int $user
 * @return float
 */
function get_user_binary_check_amount($user)
{
    $ctx = get_user_binary_check_context($user);
    return (float) ($ctx['amount'] ?? 0.0);
}

/**
 * Pretty-print amount for binary check display (admin UI).
 *
 * @param float|int|string $amount
 * @return string
 */
function format_binary_check_amount($amount)
{
    return number_format((float) $amount, 2, '.', ',');
}

function network_summary($user, $week_count)
{
    # sales [amount - cv ]
    # commissions [binary - direct - bounce - matching]
    $network = $user->primaryNode
        ->descendantsAndSelf()->with('user')->get()->groupBy('uid');
    $network_ids = $network->keys()->toArray();
    $weeks_last = getNthWeek($week_count);
    $summary_headers = [
        "name",
        "start_date",
        "end_date",
        "orders_count",
        "orders_cash",
        "sales_cv",
//        "direct_comm",
//        "binary_comm",
//        "matching_comm",
//        "bounce_comm",
    ];
    //Todo get Weekly Sales For Account
    $weekly_activities = collect();
    foreach ($weeks_last as $week) {
        $sales_cash_total = 0;
        $sales_count_total = 0;
        $sales_cv_total = 0;
//        $direct_comm_total = 0;
//        $binary_comm_total = 0;
//        $matching_comm_total = 0;
//        $bounce_comm_total = 0;

        $dates = [
            Carbon::parse($week['start_date'])->startOfDay(),
            Carbon::parse($week['end_date'])->endOfDay()->addHours(2)
        ];

        foreach ($network as $uid => $net_user) {

            $curr_user = $net_user[0]->user;
            $user_directs = $curr_user->directs;

            $orders = Transaction::where('type', 3)->whereIntegerInRaw('fromId', $user_directs->pluck('id')->toArray())->whereBetween('timestamp', $dates)->get(['id','cashAmount','BvAmount']);

            $sales_cash = $orders->sum('cashAmount');
            $sales_count = $orders->count();
            $sales_cv = abs($orders->sum('BvAmount'));

//            $direct_comm = $curr_user->direct_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');
//            $binary_comm = $curr_user->checks()->whereBetween('timestamp', $dates)->sum('cashAmount');
//            $matching_comm = $curr_user->matching_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');
//            $bounce_comm = $curr_user->bounce_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');

            $sales_count_total += $sales_count;
            $sales_cash_total += $sales_cash;
            $sales_cv_total += $sales_cv;
//            $direct_comm_total += $direct_comm;
//            $binary_comm_total += $binary_comm;
//            $matching_comm_total += $matching_comm;
//            $bounce_comm_total += $bounce_comm;
        }

        $fin = array_merge($week->makeHidden(['id'])->toArray(), [
            'orders_count' => $sales_count_total, 'orders_cash' => $sales_cash_total, 'sales_cv' => $sales_cv_total,
//            'direct_comm' => $direct_comm_total, 'binary_comm' => $binary_comm_total, 'matching_comm' => $matching_comm_total, 'bounce_comm' => $bounce_comm_total
        ]);
        $weekly_activities->push($fin);
    }
    return ['summary_headers' => $summary_headers, 'weekly_activities' => $weekly_activities];
}

function admin_network_summary($user, $week_count)
{
    # sales [amount - cv ]
    # commissions [binary - direct - bounce - matching]
    $network = $user->primaryNode
        ->descendantsAndSelf()->with('user')->get()->groupBy('uid');
    $network_ids = $network->keys()->toArray();
    $weeks_last = getNthWeek($week_count);
    $summary_headers = [
        "name",
        "start_date",
        "end_date",
        "orders_count",
        "orders_cash",
        "sales_cv",
        "direct_comm",
        "binary_comm",
        "matching_comm",
        "bounce_comm",
    ];
    //Todo get Weekly Sales For Account
    $weekly_activities = collect();
    foreach ($weeks_last as $week) {
        $sales_cash_total = 0;
        $sales_count_total = 0;
        $sales_cv_total = 0;
        $direct_comm_total = 0;
        $binary_comm_total = 0;
        $matching_comm_total = 0;
        $bounce_comm_total = 0;

        $dates = [
            Carbon::parse($week['start_date'])->startOfDay(),
            Carbon::parse($week['end_date'])->endOfDay()->addHours(2)
        ];

        foreach ($network as $uid => $net_user) {

            $curr_user = $net_user[0]->user;
            $user_directs = $curr_user->directs;

            $orders = Transaction::where('type', 3)->whereIntegerInRaw('fromId', $user_directs->pluck('id')->toArray())->whereBetween('timestamp', $dates)->get();

            $sales_cash = $orders->sum('cashAmount');
            $sales_count = $orders->count();
            $sales_cv = abs($orders->sum('BvAmount'));

            $direct_comm = $curr_user->direct_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');
            $binary_comm = $curr_user->checks()->whereBetween('timestamp', $dates)->sum('cashAmount');
            $matching_comm = $curr_user->matching_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');
            $bounce_comm = $curr_user->bounce_comm()->whereBetween('timestamp', $dates)->sum('cashAmount');

            $sales_count_total += $sales_count;
            $sales_cash_total += $sales_cash;
            $sales_cv_total += $sales_cv;
            $direct_comm_total += $direct_comm;
            $binary_comm_total += $binary_comm;
            $matching_comm_total += $matching_comm;
            $bounce_comm_total += $bounce_comm;
        }

        $fin = array_merge($week->makeHidden(['id'])->toArray(), [
            'orders_count' => $sales_count_total, 'orders_cash' => $sales_cash_total, 'sales_cv' => $sales_cv_total,
            'direct_comm' => $direct_comm_total, 'binary_comm' => $binary_comm_total, 'matching_comm' => $matching_comm_total, 'bounce_comm' => $bounce_comm_total
        ]);
        $weekly_activities->push($fin);
    }
    return ['summary_headers' => $summary_headers, 'weekly_activities' => $weekly_activities];
}

function getTotalBvSpent1($userId, $type)
{
    if ($type == 1 || $type == 3)
        $id = 4;
    else
        $id = 15;

    $sql = "SELECT SUM(`BvAmount`) as total FROM `transactions` WHERE `fromId` = '$userId' AND `type` = '$id'";
    $result = DB::select(DB::raw($sql));

    if ($result[0]->total)
        return $result[0]->total;
    else
        return 0;
}

function getTotalBV($userId, $type = 1)
{
    return abs(getTotalBvReceived($userId, $type)) - abs(getTotalBvSpent1($userId, $type));
}

function getAllAccounts($uid)
{
    $result = \App\Entities\UserNode::where('uid', $uid)->whereIntegerInRaw('type', [2, 3])->orderBy('id', 'asc')->get();
//    $sql = "SELECT * FROM `tree` WHERE uid='$uid' AND type IN (2,3) ORDER BY id ASC";
//    $result = DB::select(DB::raw($sql));
    return $result;
}

function findInTree($topNode, $refId)
{

    $left = $topNode['lft']; // +1 to exclude self.
    $right = $topNode['rght'];
    $sql = "SELECT tree.id as node_id, users.ref_id, users.fullname, users.id as user_id FROM `tree` LEFT JOIN `users` ON users.id = tree.uid WHERE `lft` BETWEEN $left AND $right AND tree.`type` = 1 AND `ref_id` LIKE '%$refId%'";
    $result = DB::select(DB::raw($sql));
    return $result;
}

function getAllAccountsByPid($id)
{
    $sql = "SELECT * FROM `tree` WHERE pid='$id' AND type IN (1,2,3) ORDER BY id ASC";
    $result = DB::select(DB::raw($sql));
    return $result[0];
}

function get_users_checks_highest($first_time, $bonus_percent)
{
    $week_start = \App\Entities\Week::latest('id')
        ->first()
        ->start_date
        ->toDateTimeString();
    $thisWeekUsers = Transaction::
    where('type', 5)
        ->where('cashAmount', '>', 0)
        ->where('timestamp', '>=', $week_start)
        ->groupBy('toId')
        ->pluck('toId')
        ->toArray();
    foreach ($thisWeekUsers as $thisWeekUser) {
        exec_stations($start_from, $bonus_percent, $thisWeekUser->id);
    }
}

function getCommission($uid, $week_start, $week_end)
{
    $check = Transaction::
    where('timestamp', '>=', $week_start)
        ->where('timestamp', '<', $week_end)
        ->where('toId', $uid)
        ->where('type', 5)
        ->sum('cashAmount');
    return $check;
}

function gotStationBounce($uid, $week_start)
{
    $check = Transaction::
    where('timestamp', '>', $week_start)
        ->where('toId', $uid)
        ->where('type', 7)->count();
    return $check;
}

function is_first_commission($uid, $week_start)
{
    $check = Transaction::
    where('type', 5)
        ->where('cashAmount', '>', 0)
        ->where('timestamp', '<', $week_start)
        ->where('toId', $uid)
        ->count();
    if ($check > 0) {
        return false;
    }
    return true;
}

function exec_stations($start_from, $bonus_percent, $user_id, $first_time)
{
    $highest_total_amount = 49800;
    if ($highest_total_amount > $start_from) {
        for ($i = $start_from; $i <= $highest_total_amount; $i += 300) {
            $stations[] = $i;
        }
    }

    $week_start = \App\Entities\Week::latest('id')
        ->first()
        ->start_date
        ->toDateTimeString();
    $user = \App\Entities\User::find($user_id);
    dump($user->ref_id);
    //TODO loop users to operate On them

    $check_this_week = getCommission($user->id, $week_start, date("Y-m-d", strtotime("$week_start +7 day")));
    dd($check_this_week);
    if ($check_this_week <= 0) {
        dump('He Does not have checks ');
        dump('========================');
        return;
    } else {
        dump('Checks This Week : ' . $check_this_week);
    }


    if (gotStationBounce($user->id, $week_start)) {
        dump('Got This Week Bounce Before  ');
        dump('========================');
        return;
    }
    $user_sales = 21;
    $comm = (($user_sales * $first_time) / 100);
    if (is_first_commission($user->id, $week_start)) {
        //--------Get 50% Station Bounce
        if (in_array($check_this_week, $stations)) {
            $this->total += $comm;
            $first_comm_users[] = $user;
            if ($release == 'true') {
                $trans = new Transaction();
                $trans->transId = generateRandomString(10);
                $trans->type = 7;
                $trans->fromId = 25;
                $trans->toId = $user->id;
                $trans->cashAmount = $comm;
                $trans->affecting = 'Station ' . $first_time;
                $trans->save();
                commission_taxes($comm, $user->id);
            }
            dump('Got ' . $first_time . '[' . $comm . ']' . ' % ');
            dump('========================');
        } else {
            dump('It is First Time But not Station');
            dump('========================');
        }
    } else {
        //TODO Check If this higher Commission
        $all_checks = [];
        $twice = 0;
        if (!in_array($check_this_week, $stations)) {
            dump('Not In Station');
            dump('========================');
            return;
        }

        foreach (Week::where('start_date', '>', $user->timestamp)->get() as $week) {
            if (($this->getCommission($user->id, $week->start_date, $week->end_date)) >= $check_this_week) {
                $twice++;
            }
        }
        if ($twice == 1) {
            $first_comm_users[] = $user;
            $this->total += $comm;
            if ($release == 'true') {
                $trans = new Transaction();
                $trans->transId = generateRandomString(10);
                $trans->type = 7;
                $trans->fromId = 0;
                $trans->toId = $user->id;
                $trans->cashAmount = $comm;
                $trans->affecting = 'Station ' . $first_time;
                $trans->save();
                commission_taxes($comm, $user->id);
            }
            dump('got Bounce ' . $comm . ' %');
            dump('========================');
        } else {
            dump('Got this station more than once');
            dump('========================');
        }
    }
    dump($this->total);
}

function promo_cashback()
{
    $promo = Promo::find(2);
    if (is_null($promo) || is_null($promo->attributes) || $promo->status != 1) {
        return false;
    }
    $attr = json_decode($promo->attributes);
    $bonus_percent = floatval($attr->bonus_percent);
    $last_week_id = (\App\Entities\Week::orderBy('id', 'desc')->first()->id - 1);
    $week = \App\Entities\Week::find($last_week_id);
    $activation = 4;
    $new_users = User::
    binaryActiveAfter($activation, $week->start_date)
        ->withCount('activeNodes as activeNodes_count')
        ->having('activeNodes_count', '>=', 3)
        ->get(['id', 'ref_id']);
    foreach ($new_users as $new_user){
        $nodes_count=($new_user->activeNodes_count<=15)?$new_user->activeNodes_count:15;
        $bonus=CashBackMapAccordingNodesCount[$nodes_count]*($bonus_percent/100);
        $replaceDebt = cashback_replace_outstanding_debt($new_user);
        if ($replaceDebt > 0) {
            // Settle cashback-replacement debt so EC returns to zero after promo credit.
            $bonus = $replaceDebt;
        }
        $affecting = 'promo-cashBack-' . $week->id;
        if (Transaction::where('type', 7)->where('toId', $new_user->id)->where('affecting', $affecting)->count() == 0) {
            addTransaction(0, $new_user->id, $bonus, 0, 7, null, $affecting);
            if ($new_user->hasActiveInstallments())
                $new_user->installments()
                    ->active()
                    ->unpaid()->first()
                    ->deductFromAmount($bonus);
        }
    }

}
function promo_stations()
{
    $promo = Promo::find(1);
    if (is_null($promo) || is_null($promo->attributes) || $promo->status != 1) {
        return false;
    }

    $attr = json_decode($promo->attributes);
    $start_from = floatval($attr->start_from);

    $bonus_percent = floatval($attr->bonus_percent);
    //TODO create Array Of stations
    $highest_total_amount = 49800;
    if ($highest_total_amount > $start_from) {
        for ($i = $start_from; $i <= $highest_total_amount; $i += 300) {
            $stations[] = $i;
        }
    }

    $last_week_id = (\App\Entities\Week::orderBy('id', 'desc')->first()->id - 1);
    $week = \App\Entities\Week::find($last_week_id);
    $all_users_checks = Transaction::
    select('transactions.toId', DB::raw('count(toId) as count'), DB::raw('sum(cashAmount) as total'))
        ->having('total', '>=', $start_from)
        ->where('type', 5)->where('cashAmount', '>', 0)->whereBetween('timestamp', [$week->start_date, $week->end_date])
        ->groupBy('toId')->get();
//    dump($all_users_checks);


    //TODO Filter Not Involved in Stations This week
    foreach ($all_users_checks as $index => $all_users_check) {
        if (!in_array($all_users_check->total, $stations)) {
            $all_users_checks->forget($index);
        }
    }
//    dump($all_users_checks);
    //TODO Filter who has recent got SAME Amount Or Greater
    foreach ($all_users_checks as $index => $all_users_check) {
        $check = Transaction::
        select('transactions.toId', DB::raw('count(toId) as count'), DB::raw('sum(cashAmount) as total'))
            ->having('total', '>=', $all_users_check->total)
            ->where('toId', $all_users_check->toId)
            ->where('type', 5)
            ->where('cashAmount', 300)
            ->where('timestamp', '<', $week->start_date)
            ->groupBy('toId')->get();
        if (!$check->count() > 0) {
            //TODO Release Bonus
            $bonus = ($all_users_check->total * $bonus_percent) / 100;
            $affecting = 'Station-' . $week->id;
            if (Transaction::where('type', 7)->where('toId', $all_users_check->toId)->where('affecting', $affecting)->count() == 0) {
                $user = User::find($all_users_check->toId);
                addTransaction(0, $all_users_check->toId, $bonus, 0, 7, null, $affecting);
                if ($user->hasActiveInstallments())
                    $user->installments()
                        ->active()
                        ->unpaid()->first()
                        ->deductFromAmount($bonus);
            }

        }
    }
    $promo->update(['status' => 0]);
}

function getDirectChildren($id, $limit = 1000)
{

    $sql = "SELECT * FROM `users`
                LEFT JOIN tree
                ON users.id=tree.uid WHERE users.`referrer_id` = '$id'
                AND `tree`.`position` = 0 AND `tree`.`pid` IS NULL LIMIT $limit";

    $result = DB::select(DB::raw($sql));
    return $result;
}

if (!function_exists('abort')) {
    /**
     * Throw an HttpException with the given data.
     *
     * @param int $code
     * @param string $message
     * @param array $headers
     * @return void
     *
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    function abort($code, $message = '', array $headers = [])
    {
        return app()->abort($code, $message, $headers);
    }
}
if (!function_exists('is_used_img')) {
    function is_used_img($img_id)
    {
        return (\App\Entities\ProductImage::where('image_id', $img_id)->count() > 0 || \App\Entities\Coupon::where('image_id', $img_id)->count() > 0);
    }
}
if (!function_exists('fixBv')) {
    function fixBv($user_id)
    {
        $user = \App\Entities\User::find($user_id);
        $nodes = $user->nodes;
        foreach ($nodes as $node) {
            $node->recalculateBv();
        }
    }
}
if (!function_exists('test_img')) {
    function test_img()
    {
        return new \Imagick();
    }
}
function shuffle_assoc(&$array)
{
    $keys = array_keys($array);

    shuffle($keys);

    foreach ($keys as $key) {
        $new[$key] = $array[$key];
    }

    $array = $new;

    return true;
}

if (!function_exists('gen_keywords')) {
    function gen_keywords()
    {
        $coll = ['Courses', 'Certificates', 'شهادات', 'كورسات', 'كورس ريادة الاعمال', 'التسويق الالكترونى', 'كورس التسويق', 'كورس تنمية بشرية', 'mha', 'مشروع', 'h,kghdk', 'اونلاين', 'vigor', 'ڤيجور', 'souq', 'earn money', 'suits', 'tie house', 'concrete', 'business', 'e commerce', 'e store', 'تجارة الكترونية', 'دوكس', 'watches', 'Dox', 'shopping', 'mall', 'coupons', 'promo codes', 'cash back', 'saving cash', 'discounts', 'online rebates', 'sales', 'deals', 'rebates', 'online rebate', 'travel', 'flight', 'hotel', 'car', 'rental', 'booking Dox', 'E Commerce', 'Online Store', 'دوكس', 'Doxllc.com', 'affiliate', 'Referral', 'Sales', 'Sales Manager', 'Earn Money', 'E Marketing', 'woman Clothes', 'Children', 'Clothes', 'Watches', 'Bundle Offer', 'packages', 'باقات', 'ساعات', 'ملابس', 'تسويق اونلاين', 'تسويق'];
        $str = "";
        $coll = array_random($coll, 15);
        foreach ($coll as $key => $node) {
            $str .= $node . ',';
        }
        return $str;
    }
}
function curl_request($url, $fields, $headers = [])
{
    $payload = json_encode($fields);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLINFO_HEADER_OUT, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_VERBOSE, true);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}

function setPhoneNumbers($phones = [])
{
    $phone_number = is_array($phones) ? implode(',', $phones) : $phones;
    return $phone_number;
}

if (!function_exists('send_sms')) {
    function send_sms($language, $phone_numbers, $message)
    {
        $username = SMS_Username;
        $password = SMS_Password;
        $sender_name = SMS_Sender;
        $environment = 1;
        if ($environment == 2) {
            $sender_name = TEST_SMS_Sender;
        }
        $result = curl_request(
            "https://smsmisr.com/api/SMS/",
            [
                'environment' => $environment, //1 for live 2 for test
                'username' => $username,
                'password' => $password,
                'language' => $language,
                'sender' => $sender_name,
                'mobile' => setPhoneNumbers($phone_numbers),
                'message' => $message,
                'delayUntil' => date('yyyyMMddHHmm')
            ],
            [
                'Content-Type: application/json',
                'Accept: application/json',
                'Accept-Language: en-US'
            ]);

        $result = json_decode($result, true);
        return $result;
        if (isset($result['code']) && in_array($result['code'], [1901, 6000])) return true;
        return false;
    }
}
if (!function_exists('bulk_send_sms')) {
    function bulk_send_sms($language, $phone_numbers, $message)
    {
        $username = SMS_Username;
        $password = SMS_Password;
        $sender_name = SMS_Sender;
        $environment = 1;
        if ($environment == 2) {
            $sender_name = TEST_SMS_Sender;
        }
        $result = curl_request(
            "https://smsmisr.com/api/SMS/",
            [
                'environment' => 1, //1 for live 2 for test
                'username' => $username,
                'password' => $password,
                'language' => $language,
                'sender' => $sender_name,
                'mobile' => $phone_numbers,
                'message' => $message,
                'delayUntil' => date('yyyyMMddHHmm')
            ],
            [
                'Content-Type: application/json',
                'Accept: application/json',
                'Accept-Language: en-US'
            ]);

        $result = json_decode($result, true);
        return $result;
        if (isset($result['code']) && in_array($result['code'], [1901, 6000])) return true;
        return false;
    }
}
if (!function_exists('send_notification')) {
    function send_notification($message, $user)
    {
        \App\Entities\Notification::create(['user_id' => $user->id, 'message' => $message]);
    }
}
if (!function_exists('gen_ref_id')) {
    function gen_ref_id()
    {
        $code = 'kn' . sprintf('%04d', (mt_rand(1, 9999)));
        while (User::where('ref_id', $code)->count() > 0) {
            $code = 'kn' . sprintf('%04d', (mt_rand(9, 9999)));
        }
        return $code;
    }
}
if (!function_exists('password_weak')) {
    function password_weak($user)
    {
        if (!is_null($user)) {
            $common_words = ['123456', '1234567', '100010001000', '111111', '654321', '000000'];
            if (in_array($user->password_text, $common_words) || $user->password_text == $user->mobile || $user->password_text == $user->ref_id || $user->password_text == $user->fullname || \App\Entities\User::where('password_text', $user->password_text)->count() > 20) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('commission_taxes')) {
    function commission_taxes($comm, $user_id)
    {
        if ($user_id != 25) {
            $transId = generateRandomString(10);
            $PC_release = Transaction::create([
                'transId' => $transId,
                'fromId' => $user_id,
                'toId' => 0,
                'type' => 1,
                'cashAmount' => round($comm * 0.05),
                'BvAmount' => 0.0,
                'hide' => 0,
                'affecting' => 'EntryTax'
            ]);
        }
    }
}
if (!function_exists('all_users_between')) {
    function all_users_between($from, $to)
    {
        $all = \App\Entities\User::whereBetWeen('timestamp', [$from, $to])->pluck('id');
        $has_orders = \App\Entities\Transaction::where('type', 3)->whereBetWeen('timestamp', [$from, $to])->whereIn('fromId', $all)->count();
        $res = ['all' => $all->count(), 'has_orders' => $has_orders];
        return $res;
    }
}
if (!function_exists('verifyPin')) {
    function verifyPin($user, $pin)
    {

        return;
    }
}
if (!function_exists('get_primary_running')) {
    function get_primary_running($user_id)
    {
        $user = \App\Entities\User::find($user_id);
        $primary_node = $user->PrimaryNode;
        $pr_bv = $primary_node->simulateBvCache();
        $running = 1;
        if (!equal($pr_bv['bv_left'], $pr_bv['bv_right'])) {
            if (max($pr_bv['bv_left'], $pr_bv['bv_right']) == $pr_bv['bv_right']) {
                $running = 2;
            }
        }
        return $running;
    }
}
if (!function_exists('verify_bv_bounce')) {
    function verify_bv_bounce($user_id)
    {
        $user = \App\Entities\User::find($user_id);
        $date_from = '2020-08-04 16:00:00';
        $date_to = '2020-08-09 16:00:00';

//        return $running;
    }
}
if (!function_exists('tax_count')) {
    function tax_count($value)
    {
        if (strtoupper($_SESSION['ref_id']) != 'VIGOR0') {
            return $value;
        } else {
            return round($value / 8);
        }
    }
}
if (!function_exists('get_esmc_details')) {
    function get_esmc_details($user)
    {
        $esmc_packages = EsmcPackage::all()->pluck('product_id')->toArray();
        $esmc_packages = array_merge($esmc_packages, [9527, 9528, 9529]);
        foreach ($user->orders as $order) {
            foreach ($order->items as $order_item) {
                if (in_array($order_item->product->id, $esmc_packages)) {
                    return ['package_name' => $order_item->product->product_name, 'order' => $order];
                }
            }
        }
        return [];
    }
}

if (!function_exists('app')) {
    /**
     * Get the available container instance.
     *
     * @param string $make
     * @param array $parameters
     * @return mixed|\App\Application
     */
    function app($make = null, $parameters = [])
    {
        if (is_null($make)) {
            return \App\Application::getInstance();
        }

        return \App\Application::getInstance()->make($make, $parameters);
    }
}
if (!function_exists('request')) {
    /**
     * Get an instance of the current request or an input item from the request.
     *
     * @param array|string|null $key
     * @param mixed $default
     * @return \Illuminate\Http\Request|string|array
     */
    function request($key = null, $default = null)
    {
        if (is_null($key)) {
            return app('request');
        }

        if (is_array($key)) {
            return app('request')->only($key);
        }

        $value = app('request')->__get($key);

        return is_null($value) ? value($default) : $value;
    }
}

if (!function_exists('prospect_get_status')) {

    function prospect_get_status($pros)
    {
        $res = "--";
        if (!is_null($pros->Dist)) {
            if ($pros->Dist->signup == 1) {
                $res = 'SignUp' . \App\Entities\User::find($pros->Dist->new_user_id)->ref_id;
            } elseif ($pros->Dist->follow_up == 1) {
                $res = 'FollowUp';
            } elseif ($pros->Dist->presentation == 1) {
                $res = 'Presentation';
            } elseif ($pros->Dist->calling == 1) {
                $res = 'Call';
            }
        }

        return $res;
    }
}

if (!function_exists('base_path')) {
    /**
     * Get the path to the base of the install.
     *
     * @param string $path
     * @return string
     */
    function base_path($path = '')
    {
        return app()->basePath() . ($path ? '/' . $path : $path);
    }
}
if (!function_exists('check_prospects_perm')) {
    /**
     * Get the path to the base of the install.
     *
     * @param string $ref_id
     * @return string
     */
    function check_prospects_perm($ref_id = '')
    {
        $user = \App\Entities\User::where('ref_id', $ref_id)->first();
        if (!is_null($user)) {
            if ($user->perms()->where('permID', 52)->count() == 0 && $user->timestamp < date('Y-m-d', strtotime('-30 days', strtotime(date('Y-m-d'))))) {
                $user->perms()->create(['userID' => $user->id, 'permID' => 52, 'value' => 1, 'addDate' => date('Y-m-d')]);
                return true;
            }
        }
    }
}

if (!function_exists('decrypt')) {
    /**
     * Decrypt the given value.
     *
     * @param string $value
     * @return string
     */
    function decrypt($value)
    {
        return app('encrypter')->decrypt($value);
    }
}

if (!function_exists('dispatch')) {
    /**
     * Dispatch a job to its appropriate handler.
     *
     * @param mixed $job
     * @return mixed
     */
    function dispatch($job)
    {
        return app(Dispatcher::class)->dispatch($job);
    }
}

if (!function_exists('config')) {
    /**
     * Get / set the specified configuration value.
     *
     * If an array is passed as the key, we will assume you want to set an array of values.
     *
     * @param array|string $key
     * @param mixed $default
     * @return mixed
     */
    function config($key = null, $default = null)
    {
        if (is_null($key)) {
            return app('config');
        }

        if (is_array($key)) {
            return app('config')->set($key);
        }

        return app('config')->get($key, $default);
    }
}

if (!function_exists('database_path')) {
    /**
     * Get the path to the database directory of the install.
     *
     * @param string $path
     * @return string
     */
    function database_path($path = '')
    {
        return app()->databasePath() . ($path ? '/' . $path : $path);
    }
}

if (!function_exists('encrypt')) {
    /**
     * Encrypt the given value.
     *
     * @param string $value
     * @return string
     */
    function encrypt($value)
    {
        return app('encrypter')->encrypt($value);
    }
}

if (!function_exists('env')) {
    /**
     * Gets the value of an environment variable. Supports boolean, empty and null.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function env($key, $default = null)
    {
        $value = getenv($key);

        if ($value === false) {
            return value($default);
        }

        switch (strtolower($value)) {
            case 'true':
            case '(true)':
                return true;

            case 'false':
            case '(false)':
                return false;

            case 'empty':
            case '(empty)':
                return '';

            case 'null':
            case '(null)':
                return;
        }

        if (Str::startsWith($value, '"') && Str::endsWith($value, '"')) {
            return substr($value, 1, -1);
        }

        return $value;
    }
}
if (!function_exists('purchaseCalc')) {
    function purchaseCalc($user, $sum = false)
    {
        $categories = \App\Entities\Category::where('type', 0)->get(['id', 'name']);


        $collection = collect();
        if ($sum) {
            foreach ($categories as $category) {
                $query_in = Transaction::where('toId', $user->id)
                    ->whereIntegerInRaw('type', [
                        $user->getTransactionIdByKey('pc_redeem')
                    ])->where('category_id', $category->id);
                $query_out = Transaction::where('fromId', $user->id)
                    ->whereIntegerInRaw('type', [
                        $user->getTransactionIdByKey('pc_purchases'),
                        $user->getTransactionIdByKey('expired_pc')
                    ])->where('category_id', $category->id);


                $collection->push(['id' => $category->id, 'category_name' => getDataOfLang($category->name), 'amount' => ($query_in->sum('cashAmount') - $query_out->sum('cashAmount'))]);
            }
        } else {
            return ['in' => Transaction::where('toId', $user->id)->where('type', 11)->get(), 'out' => Transaction::where('fromId', $user->id)->whereIntegerInRaw('type', [12, 20])->get()];
        }

        return $collection;
    }
}
if (!function_exists('factory')) {
    /**
     * Create a model factory builder for a given class, name, and amount.
     *
     * @param dynamic  class|class,name|class,amount|class,name,amount
     * @return \Illuminate\Database\Eloquent\FactoryBuilder
     */
    function factory()
    {
        app('db');

        $factory = app('Illuminate\Database\Eloquent\Factory');

        $arguments = func_get_args();

        if (isset($arguments[1]) && is_string($arguments[1])) {
            return $factory->of($arguments[0], $arguments[1])->times(isset($arguments[2]) ? $arguments[2] : 1);
        } elseif (isset($arguments[1])) {
            return $factory->of($arguments[0])->times($arguments[1]);
        } else {
            return $factory->of($arguments[0]);
        }
    }
}

if (!function_exists('info')) {
    /**
     * Write some information to the log.
     *
     * @param string $message
     * @param array $context
     * @return void
     */
    function info($message, $context = [])
    {
        return app('Psr\Log\LoggerInterface')->info($message, $context);
    }
}

if (!function_exists('disable_pc')) {
    function disable_pc()
    {
        $cart = \Cart::getContent();
        if (count($cart) > 0) {
            $item = $cart->first();
            if (isset($item['product_type'])) {
                $productType = (int)$item['product_type'];
            } elseif (isset($item->attributes['product_type'])) {
                $productType = (int)$item->attributes['product_type'];
            } else {
                $productId = $item->attributes['product_id'] ?? null;
                if (!$productId) {
                    $pv = \App\Entities\ProductVariation::find($item['id']);
                    $productId = $pv ? $pv->product_id : null;
                }
                $prod = $productId ? \App\Entities\Product::find($productId) : null;
                $productType = $prod ? (int)$prod->product_type : 0;
            }
            return $productType != 0;
        }
        return false;
    }
}
if (!function_exists('enough_order_pc')) {
    function enough_order_pc()
    {
        $user = Auth::user();
        $cart = \Cart::getContent()->groupBy('product_cat');

        $pc_balances = purchaseCalc($user, true);

        $general = $pc_balances->where('id', 0)->first()['amount'];

        foreach ($cart as $cat_id => $items) {
            $cat_balance = $pc_balances->where('id', $cat_id)->first()['amount'];
            foreach ($items as $item) {
                $required = $item->quantity * $item->price;
                if ($required > $cat_balance) {
                    $diff = $required - $cat_balance;
                    if ($required > ($cat_balance + $general)) {

                        return false;
                    }
                    $general = $general - $diff;
                    $cat_balance = 0;
                } else {
                    $cat_balance = $cat_balance - $required;
                }
            }
        }

        return true;
    }
}
if (!function_exists('user_card_pc_in_transactions')) {
    function user_card_pc_in_transactions($user_id, $user_card_id)
    {
        return Transaction::where('toId', $user_id)->where('type', 11)->where('affecting', $user_card_id)->get();
    }
}
if (!function_exists('get_pc_in_by_cat')) {
    function get_pc_in_by_cat($user_id, $cat_id, $user_card_id)
    {
        return floatval(Transaction::where('toId', $user_id)->where('type', 11)->where('affecting', $user_card_id)->where('category_id', $cat_id)->sum('cashAmount'));
    }
}
if (!function_exists('get_pc_out_by_cat_after_date')) {
    function get_pc_out_by_cat_after_date($user_id, $cat_id, $user_card)
    {
        return floatval(Transaction::where('fromId', $user_id)->whereIntegerInRaw('type', [12, 20])->whereDate('timestamp', '>', $user_card->created_at)->where('category_id', $cat_id)->sum('cashAmount'));
    }
}
if (!function_exists('expire_pc')) {
    function expire_pc($user_id, $cat_id, $amount, $user_card_id)
    {
        if ($amount > 0) {
            addTransaction($user_id, 0, $amount, 0, 20, $cat_id, $user_card_id);
        }
    }
}
if (!function_exists('get_pc_balance_cat')) {
    function get_pc_balance_cat($user_id, $cat_id)
    {
        return floatval(Transaction::where('toId', $user_id)->where('type', 11)->where('category_id', $cat_id)->sum('cashAmount')) - floatval(Transaction::where('fromId', $user_id)->whereIntegerInRaw('type', [12, 20])->where('category_id', $cat_id)->sum('cashAmount'));
    }
}
if (!function_exists('prepare_order_pc')) {
    function prepare_order_pc()
    {
        $user = Auth::user();

        $cart = \Cart::getContent()->groupBy(function ($item) {
            return (int)($item->attributes['product_cat'] ?? 0);
        });

        $pc_balances = purchaseCalc($user, true);

        $general = $pc_balances->where('id', 0)->first()['amount'];
        $cat_trans = collect();
        $initial_general = $general;

        foreach ($cart as $cat_id => $items) {

            $cat_balance = $pc_balances->where('id', $cat_id)->first()['amount'];
            $required = 0;
            foreach ($items as $item) {
                $required += ($item->quantity * $item->price);
            }
            $diff = 0;
            if ($required > $cat_balance) {
                $diff = $required - $cat_balance;
                if ($required > ($cat_balance + $general)) {
                    return false;
                }
                $general = $general - $diff;

                if ($cat_balance > 0) {
                    $cat_trans->put($cat_id, $cat_balance);
                }
            } else {
                $cat_trans->put($cat_id, $required);
            }
        }
        $cat_trans->put(0, ($initial_general - $general));

        return $cat_trans;
    }
}
function cart_items_totals($cart_items)
{

}

if (!function_exists('redirect')) {
    /**
     * Get an instance of the redirector.
     *
     * @param string|null $to
     * @param int $status
     * @param array $headers
     * @param bool $secure
     * @return \App\Http\Redirector|\Illuminate\Http\RedirectResponse
     */
    function redirect($to = null, $status = 302, $headers = [], $secure = null)
    {
        $redirector = new App\Http\Redirector(app());

        if (is_null($to)) {
            return $redirector;
        }

        return $redirector->to($to, $status, $headers, $secure);
    }
}

if (!function_exists('resource_path')) {
    /**
     * Get the path to the resources folder.
     *
     * @param string $path
     * @return string
     */
    function resource_path($path = '')
    {
        return app()->basePath() . '/resources' . ($path ? '/' . $path : $path);
    }
}

if (!function_exists('response')) {
    /**
     * Return a new response from the application.
     *
     * @param string $content
     * @param int $status
     * @param array $headers
     * @return \Illuminate\Http\Response|\App\Http\ResponseFactory
     */
    function response($content = '', $status = 200, array $headers = [])
    {
        $factory = new App\Http\ResponseFactory;

        if (func_num_args() === 0) {
            return $factory;
        }

        return $factory->make($content, $status, $headers);
    }
}

if (!function_exists('route')) {
    /**
     * Generate a URL to a named route.
     *
     * @param string $name
     * @param array $parameters
     * @return string
     */
    function route($name, $parameters = [])
    {
        return (new App\Http\UrlGenerator(app()))
            ->route($name, $parameters);
    }
}

if (!function_exists('storage_path')) {
    /**
     * Get the path to the storage folder.
     *
     * @param string $path
     * @return string
     */
    function storage_path($path = '')
    {
        return app()->storagePath($path);
    }
}

if (!function_exists('trans')) {
    /**
     * Translate the given message.
     *
     * @param string $id
     * @param array $parameters
     * @param string $locale
     * @return string
     */
    function trans($id = null, $parameters = [], $locale = null)
    {
        if (is_null($id)) {
            return app('translator');
        }

        return app('translator')->trans($id, $parameters, $locale);
    }
}

if (!function_exists('trans_choice')) {
    /**
     * Translates the given message based on a count.
     *
     * @param string $id
     * @param int|array|\Countable $number
     * @param array $replace
     * @param string|null $locale
     * @return string
     */
    function trans_choice($id, $number, array $replace = [], $locale = null)
    {
        return app('translator')->transChoice($id, $number, $replace, $locale);
    }
}

if (!function_exists('url')) {
    /**
     * Generate a url for the application.
     *
     * @param string $path
     * @param mixed $parameters
     * @param bool $secure
     * @return string
     */
    function url($path = null, $parameters = [], $secure = null)
    {
        return (new App\Http\UrlGenerator(app()))
            ->to($path, $parameters, $secure);
    }
}

if (!function_exists('current_url')) {
    /**
     * Generate a url for the application.
     *
     * @param string $path
     * @param mixed $parameters
     * @param bool $secure
     * @return string
     */
    function current_url($parameters = [])
    {
        if (!$parameters)
            return (new App\Http\UrlGenerator(app()))
                ->full();

        return Request::capture()
            ->fullUrlWithQuery($parameters);
    }
}

if (!function_exists('view')) {
    /**
     * Get the evaluated view contents for the given view.
     *
     * @param string $view
     * @param array $data
     * @param array $mergeData
     * @return \Illuminate\View\View
     */
    function view($view = null, $data = [], $mergeData = [])
    {
        $factory = app('view');

        if (func_num_args() === 0) {
            return $factory;
        }

        return $factory->make($view, $data, $mergeData);
    }
}

if (!function_exists('config_path')) {
    /**
     * Return the path to config files
     * @param null $path
     * @return string
     */
    function config_path($path = null)
    {
        return app()->getConfigurationPath(rtrim($path, ".php"));
    }
}

if (!function_exists('public_path')) {

    /**
     * Return the path to dir
     * @param null $path
     * @return string
     */
    function public_path($path = null)
    {
        return rtrim(app()->basePath('public/' . $path), '/');
    }
}

if (!function_exists('app_path')) {

    /**
     * Return the path to dir
     * @param null $path
     * @return string
     */
    function app_path($path = null)
    {
        return rtrim(app()->basePath($path), '/');
    }
}

if (!function_exists('storage_path')) {

    /**
     * Return the path to storage dir
     * @param null $path
     * @return string
     */
    function storage_path($path = null)
    {
        return app()->storagePath($path);
    }
}

if (!function_exists('database_path')) {

    /**
     * Return the path to database dir
     * @param null $path
     * @return string
     */
    function database_path($path = null)
    {
        return app()->databasePath($path);
    }
}

if (!function_exists('resource_path')) {

    /**
     * Return the path to resource dir
     * @param null $path
     * @return string
     */
    function resource_path($path = null)
    {
        return app()->resourcePath($path);
    }
}

if (!function_exists('asset')) {
    /**
     * Generate an asset path for the application.
     *
     * @param string $path
     * @param bool $secure
     * @return string
     */
    function asset($path, $secure = null)
    {
        return app('url')->asset($path, $secure);
    }
}

if (!function_exists('elixir')) {
    /**
     * Get the path to a versioned Elixir file.
     *
     * @param string $file
     * @return string
     */
    function elixir($file)
    {
        static $manifest = null;
        if (is_null($manifest)) {
            $manifest = json_decode(file_get_contents(public_path() . '/build/rev-manifest.json'), true);
        }
        if (isset($manifest[$file])) {
            return '/build/' . $manifest[$file];
        }
        throw new InvalidArgumentException("File {$file} not defined in asset manifest.");
    }
}

if (!function_exists('auth')) {
    /**
     * Get the available auth instance.
     *
     * @return \Illuminate\Contracts\Auth\Guard
     */
    function auth()
    {
        return app('Illuminate\Contracts\Auth\Guard');
    }
}

if (!function_exists('bcrypt')) {
    /**
     * Hash the given value.
     *
     * @param string $value
     * @param array $options
     * @return string
     */
    function bcrypt($value, $options = array())
    {
        return app('hash')->make($value, $options);
    }
}

if (!function_exists('redirect')) {
    /**
     * Get an instance of the redirector.
     *
     * @param string|null $to
     * @param int $status
     * @param array $headers
     * @param bool $secure
     * @return \Illuminate\Routing\Redirector|\Illuminate\Http\RedirectResponse
     */
    function redirect($to = null, $status = 302, $headers = array(), $secure = null)
    {
        if (is_null($to)) return app('redirect');
        return app('redirect')->to($to, $status, $headers, $secure);
    }
}

if (!function_exists('response')) {
    /**
     * Return a new response from the application.
     *
     * @param string $content
     * @param int $status
     * @param array $headers
     * @return \Symfony\Component\HttpFoundation\Response|\Illuminate\Contracts\Routing\ResponseFactory
     */
    function response($content = '', $status = 200, array $headers = array())
    {
        $factory = app('Illuminate\Contracts\Routing\ResponseFactory');
        if (func_num_args() === 0) {
            return $factory;
        }
        return $factory->make($content, $status, $headers);
    }
}
function raw($value)
{
    return new Illuminate\Database\Query\Expression($value);
}

if (!function_exists('secure_asset')) {
    /**
     * Generate an asset path for the application.
     *
     * @param string $path
     * @return string
     */
    function secure_asset($path)
    {
        return asset($path, true);
    }
}

if (!function_exists('secure_url')) {
    /**
     * Generate a HTTPS url for the application.
     *
     * @param string $path
     * @param mixed $parameters
     * @return string
     */
    function secure_url($path, $parameters = array())
    {
        return url($path, $parameters, true);
    }
}

if (!function_exists('session')) {
    /**
     * Get / set the specified session value.
     *
     * If an array is passed as the key, we will assume you want to set an array of values.
     *
     * @param array|string $key
     * @param mixed $default
     * @return mixed
     */
    function session($key = null, $default = null)
    {
        if (is_null($key)) return app('session');
        if (is_array($key)) return app('session')->put($key);
        return app('session')->get($key, $default);
    }
}

if (!function_exists('cookie')) {
    /**
     * Create a new cookie instance.
     *
     * @param string $name
     * @param string $value
     * @param int $minutes
     * @param string $path
     * @param string $domain
     * @param bool $secure
     * @param bool $httpOnly
     * @return \Symfony\Component\HttpFoundation\Cookie
     */
    function cookie($name = null, $value = null, $minutes = 0, $path = null, $domain = null, $secure = false, $httpOnly = true)
    {
        $cookie = app('Illuminate\Contracts\Cookie\Factory');
        if (is_null($name)) {
            return $cookie;
        }
        return $cookie->make($name, $value, $minutes, $path, $domain, $secure, $httpOnly);
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate a CSRF token form field.
     *
     * @return \Illuminate\Support\HtmlString
     */
    function csrf_field()
    {
        return new HtmlString('<input type="hidden" name="_token" value="' . csrf_token() . '">');
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get the CSRF token value.
     *
     * @return string
     *
     * @throws \RuntimeException
     */
    function csrf_token()
    {
        $session = app('session');
        if (isset($session)) {
            return $session->token();
        }
        throw new RuntimeException('Application session store not set.');
    }
}


// Nodes Helpers
if (!function_exists('collect_nodes')) {
    /**
     * Create a nodes collection from the given value.
     *
     * @param mixed $value
     * @return NodesCollection
     */
    function collect_nodes($value = null)
    {
        return new NodesCollection($value);
    }
}

// Old Website Helpers
function make_url($url)
{
    return WEBSITE_URL . '/' . $url;
}

function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function stringifyVariations($items)
{
    $string = "";
    foreach ($items as $item) {
        $string .= ucfirst($item->name) . ": " . $item->value . ' | ';
    }
    return rtrim($string, ' |');
}

function make_random_custom_string($N, $alphabet = "ABCDEFGHIJKLMNOPQRST1234567890")
{
    $s = "";
    for ($i = 0; $i != $N; ++$i)
        $s .= $alphabet[mt_rand(0, strlen($alphabet) - 1)];
    return $s;
}

function thumbnail($file, $thumb = 'md')
{
    return url(UPLOAD_URL . '/thumbs/' . $thumb . '_thumb_' . $file);
}

function orderStatus($status)
{
    switch ($status) {
        case 0:
            return 'Not Delivered';
        case 1:
            return 'Pending';
        case 2:
            return 'Delivered';
        case 3:
            return 'Mistakes';
        case 4:
            return 'Archive';
        case 5:
            return 'No Answer';
        default:
            return 'LOL?';
    }
}

function populateFromRequest($field)
{
    return Request::has($field) ? trim(Request::get($field)) : '';
}

function orderType($status)
{
    switch ($status) {
        case 0:
            return 'Admin Order';
        case 1:
            return 'Shop Purchase';
        case 2:
            return 'Shop Purchase (Modified)';
        default:
            return 'LOL?';
    }
}

function bvClassNames($activation_id, $plan = 1)
{
    $bvClasses = (new \App\Entities\UserNode())
        ->getActivationTypes($plan);

    if ($bvClasses->has($activation_id))
        return $bvClasses->get($activation_id);

    return [
        'name' => 'Inactive',
        'class' => 'doxonly'
    ];
}

function getBvClasses($all = false, $plan = 1)
{
    $bvClasses = (new \App\Entities\UserNode())
        ->getActivationTypes($plan)
        ->sortBy('bv');

    if ($all)
        return $bvClasses->toArray();
    else
        return $bvClasses->reject(function ($i) {
            return $i['active'] == false;
        })->toArray();
}


function refIdPresenter($raw)
{
    return $raw;
}

function equal($var1, $var2)
{
    return $var1 == $var2;
}

function vigorMemberTypes()
{
    return [
        1 => 'Chairman',
        2 => 'GVCL',
        3 => 'VCL',
        4 => 'NCC'
    ];
}

function vigorMemberType($type)
{
    $types = vigorMemberTypes();
    return isset($types[$type]) ? $types[$type] : 'NF';
}

function getSoldDelivered($variation_id)
{
    $variation = App\Entities\ProductVariation::findOrFail($variation_id);
    return $variation->orderItems()->whereHas('order', function ($q) {
        $q->where('status', '>=', 0);
    })->sum('quantity');


}

function getStockIn($variation_id)
{
    return App\Entities\ProductVariationStock::where('variation_id', $variation_id)->sum('stock_in');
}

function getStockOut($variation_id)
{
    return App\Entities\ProductVariationStock::where('variation_id', $variation_id)->sum('stock_out');
}

function getRemaining($variation_id)
{
    return getStockIn($variation_id) - (getStockOut($variation_id) + getSoldDelivered($variation_id));
}

function variation_remaining($variation)
{
    return $variation->stock->sum('stock_in') - ($variation->stock->sum('stock_out') + getSoldDelivered($variation->id));
}

function available_variations($variations)
{
    $res = $variations;
    foreach ($variations as $key => $variation) {
        if (variation_remaining($variation) <= 0 || $variation->product->hide == 1) {
            $variations->forget($key);
        }
    }
    return $res;
}

function getRemainingOfProduct($variations)
{
    $res = 0;
    foreach ($variations->pluck('id')->toArray() as $variation_id) {
        $res += (getStockIn($variation_id) - (getStockOut($variation_id) + getSoldDelivered($variation_id)));
    }
    return $res;
}

function variation_attributes()
{

}

function getVariationAttributes($variation_id)
{
    $sql = "SELECT `name`  FROM `product_attributes` WHERE `variation_id` = $variation_id GROUP BY `name`";

    $result = DB::select(DB::raw($sql));

    $data = array();
    if ($result) {
        foreach ($result as $row) {

            $row->value = getAttributeValue($row->name, $variation_id);
            $data[$row->name] = $row;

        }
    }

    return $data;

}

function getVariationRemaining($variation_id)
{

//    $sql = "SELECT SUM(stock_in) as total_stock FROM `product_stock` WHERE variation_id = '$variation_id' ";
//    $result = DB::select(DB::raw($sql));
    $result = ProductVariationStock::where('variation_id', $variation_id)->sum('stock_in');

    return intval($result) - getSoldDelivered($variation_id);

}

function getVariationAllStock($variation_id)
{
    $sql = "SELECT SUM(stock_in) as total_stock FROM `product_stock` WHERE variation_id = '$variation_id' ";
    $result = DB::select(DB::raw($sql));

    return $result[0]->total_stock;
}

function getProductImages($product_id, $variation_id = 0)
{
    global $dbLink;

    $product_id = $dbLink->escape_string($product_id);
    $variation_id = $dbLink->escape_string($variation_id);

    $sql = "SELECT * FROM product_images LEFT JOIN images ON images.id = product_images.image_id WHERE product_id = $product_id AND variation_id = $variation_id";
//        echo $sql;
    $result = DB::select(DB::raw($sql));

    return $result;
}

function getVariationAllStockAllAreas($variation_id)
{
    global $dbLink;
    $sql = "SELECT SUM(stock_in) as total_stock FROM `product_stock` WHERE variation_id = '$variation_id'";
    $result = DB::select(DB::raw($sql));
    if ($result)
        return $result->total_stock;
    else
        return $result;
}

function variation_attr_string($attrs)
{
    $res = '';
    foreach ($attrs as $attr) {
        $res .= __('lang.' . mb_strtolower($attr['name'])) . ':' . $attr['value'] . '  ';
    }
    return $res;
}

function product_attrs($product, $variations)
{

    $arr = [];
    $common_colors = $product->attributes->whereIn('variation_id', $variations->pluck('id')->toArray())->where('name', 'color')->groupBy('value');
    foreach ($common_colors as $color => $var_attribute) {
        $temp = [];
        foreach ($var_attribute as $i => $item) {
            $temp[$item['variation_id']] = ProductAttribute::where('variation_id', $item['variation_id'])->where('name', 'size')->first()->value;
        }
        $arr[$color] = $temp;

    }

    return $arr;
}

function getAttributeValue($attr, $variation_id)
{
    global $dbLink;

    $sql = "SELECT `name`, `value`  FROM `product_attributes` WHERE `variation_id` = $variation_id AND `name` = '$attr'";
//        echo $sql;
    $result = DB::select(DB::raw($sql));
    $data = "";
    if ($result) {
        foreach ($result as $row) {
            $data = $row->value;
        }
    }
    //var_dump($data);
    return $data;
}

function getAllImagesInGallery($gallery_id, $limit = 5, $page = 1)
{
    $page = ($page - 1) * $limit;
    $sql = "SELECT * FROM images WHERE gallery_id = '$gallery_id'  ORDER BY updated_at DESC LIMIT $page, $limit";
    $result = DB::select(DB::raw($sql));;
    return $result;
}

if (!function_exists('BuildFields')) {
    function BuildFields($name, $value = null, $type = "text", $json = null, $other = null)
    {
        $lang = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLanguagesKeys();
        $out = "";
        if ($other != null) {
            $others = "";
            foreach ($other as $key => $o) {
                $others .= "$key ='$o' ";
            }
        } else {
            $others = null;
        }

        foreach (array_chunk($lang, 2) as $lans) {
            foreach ($lans as $key => $lan) {
                $out .= '<div class="row form-group">';
                if (!is_null($value)) {
                    $old = '';
                    $newValue = $value[$lan];
                    $valueInput = $newValue;
                    $newValue = $valueInput;
                } else if (!is_null($json) && $json != 'null') {
                    $old = '';
                    $newValueJson = $json != null ? (array)json_decode($json) : null;
                    $valueInput = $newValueJson[$lan];
                    $newValue = $valueInput;
                } else {
                    $old = old(Str::snake(Str::camel($name)));
                    $newValue = $old ? $old[$lan] : '';
                    $valueInput = $newValue;
                    $newValue = $valueInput;
                }


                $out .= '<label class="col-lg-2 col-md-2 col-sm-2 col-xs-12 control-label" for="' . $name . '" >' . __('lang.' . $name) . ' [' . $lan . ']</label >';
                $out .= '<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">';
                if ($type != 'textarea') {
                    $out .= '<input type = "' . $type . '" class="form-control ls-group-input"  name="' . Str::snake(Str::camel($name)) . '[' . $lan . ']" id="' . Str::snake(Str::camel($name)) . '[' . $lan . ']" placeholder="' . $name . ' in [' . $lan . ']" ' . $others . ' value="' . $valueInput . '"  />';
                } else {
                    $out .= '<textarea id="' . Str::snake(Str::camel($name)) . '_' . $lan . '" rows="5"  name="' . Str::snake(Str::camel($name)) . '[' . $lan . ']"  class="form-control ls-group-input summernote"   placeholder="' . $name . ' in ' . $lan . '" ' . $others . '>' . $newValue . '</textarea>';
                }
                $out .= '</div>';
                $out .= '</div >';

            }
        }
        return $out;
    }
}


if (!function_exists('getDataOfLang')) {
    function getDataOfLang($json)
    {
        if (empty($json)) {
            return '';
        }
        $CurrentLocale = \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocale();

        if (is_array($json)) {
            return $json[$CurrentLocale] ?? reset($json);
        }

        $arrayJson = (array)json_decode($json, true);

        if (isset($arrayJson[$CurrentLocale])) {
            return $arrayJson[$CurrentLocale];
        } else {
            return is_string($json) ? $json : null;
        }
    }
}


if (!function_exists('getReverseDirection')) {
    function getReverseDirection()
    {
        $cD = getDir();
        return $cD == 'rtl' ? 'left' : 'right';
    }
}
if (!function_exists('getDirection')) {

    function getDirection()
    {
        $cD = getDir();
        return $cD == 'rtl' ? 'right' : 'left';
    }
}
if (!function_exists('getDir')) {
    function getDir()
    {
        return \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getCurrentLocaleDirection();
    }
}

if (!function_exists('uploadPhoto')) {
    function uploadPhoto($photo, $photo_id, $type = 'new')
    {
        if ($type == 'new') {
            $photoName = uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/'), $photoName);
            $photo = new Photo();
            $photo->photo = $photoName;
            $photo->save();
            return $photo->id;
        } elseif ($type == 'edit' && !is_null($photo)) {
            $old_photo = Photo::find($photo_id);
            if (!is_null($old_photo)) {
                \File::delete(public_path('uploads/' . $old_photo->photo));
                $old_photo->delete();
            }
            $photoCat = uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/'), $photoCat);
            $photo = new Photo();
            $photo->photo = $photoCat;
            $photo->save();
            return $photo->id;
        } elseif ($type == 'delete') {
            $old_photo = Photo::find($photo_id);
            if ($old_photo) {
                \File::delete(public_path('uploads/' . $old_photo->photo));
                $old_photo->delete();
            }
            return null;
        }
    }
}

if (!function_exists('getPhoto')) {
    function getPhoto($photo_id)
    {
        $photo = Photo::find($photo_id);
        return $photo != null ? $photo->photo : null;
    }
}


if (!function_exists('searchAndReplace')) {
    function searchAndReplace($textData)
    {
        $text = $textData;
        if (strpos($text, '###')) {
            $ids = [];
            $expoldeTexts = explode('###', $text);
            foreach ($expoldeTexts as $key => $expoldeText) {
                if ($key != 0) {
                    if (strpos($expoldeText, '##')) {
                        $expoldeText = '###' . $expoldeText;
                        $ini = strpos($expoldeText, '###');
                        $ini += strlen('###');
                        $len = strpos($expoldeText, '##', $ini) - $ini;
                        $ids [] = substr($expoldeText, $ini, $len);


                    }
                }
            }
            if (count($ids) > 0) {
                foreach ($ids as $id) {
                    $text = str_replace('###' . $id . '##', '<iframe width="560" height="315" src="https://www.youtube.com/embed/' . $id . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>', $text);
                }
            }
        }

        return $text;


    }
}

function get_string_between($string, $start, $end)
{
    $string = ' ' . $string;
    $ini = strpos($string, $start);
    if ($ini == 0) return '';
    $ini += strlen($start);
    $len = strpos($string, $end, $ini) - $ini;
    return substr($string, $ini, $len);
}

if (!function_exists('get_user_quality_score')) {
    function get_user_quality_score($userId)
    {
        return app(\App\Services\QualityAssuranceService::class)->getUserQualityScore($userId);
    }
}

if (!function_exists('kian_product_image_url')) {
    /**
     * Resolves product or variation image safely with disk existence checking
     * and elegant luxury branded fallback.
     *
     * @param \App\Entities\Product|int|null $product
     * @param \App\Entities\ProductVariation|null $variation
     * @param string $size 'lg' | 'md' | 'orig'
     * @return string
     */
    function kian_product_image_url($product = null, $variation = null, $size = 'lg')
    {
        $checkImageObj = function($img) use ($size) {
            if (!$img || empty($img->url)) return null;
            $url = $img->url;
            $candidates = [
                'uploads/thumbs/' . $size . '_thumb_' . $url,
                'uploads/thumbs/lg_thumb_' . $url,
                'uploads/' . $url,
                'uploads/sources/' . $url,
            ];
            foreach ($candidates as $cand) {
                if (file_exists(public_path($cand))) {
                    return asset($cand);
                }
            }
            return null;
        };

        // 1. Try provided variation
        if ($variation && $variation->images) {
            foreach ($variation->images as $img) {
                $res = $checkImageObj($img);
                if ($res) return $res;
            }
        }

        // Resolve product model if needed
        if (is_numeric($product)) {
            $product = \App\Entities\Product::find($product);
        }

        // 2. Try product direct images
        if ($product && $product->images) {
            foreach ($product->images as $img) {
                $res = $checkImageObj($img);
                if ($res) return $res;
            }
        }

        // 3. Try any variation of product
        if ($product && $product->variations) {
            foreach ($product->variations as $var) {
                if ($var->images) {
                    foreach ($var->images as $img) {
                        $res = $checkImageObj($img);
                        if ($res) return $res;
                    }
                }
            }
        }

        return asset('site/images/kian-product-placeholder.svg');
    }
}

if (!function_exists('kian_category_image_url')) {
    /**
     * Resolves category image with disk verification and fallback.
     *
     * @param \App\Entities\Category|int|null $category
     * @return string
     */
    function kian_category_image_url($category)
    {
        if (is_numeric($category)) {
            $category = \App\Entities\Category::find($category);
        }
        if (!$category) {
            return asset('site/images/kian-product-placeholder.svg');
        }

        if (!empty($category->small_img) && file_exists(public_path('categories/' . $category->small_img))) {
            return asset('categories/' . $category->small_img);
        }
        if (!empty($category->img) && file_exists(public_path('categories/' . $category->img))) {
            return asset('categories/' . $category->img);
        }

        // Check ID based fallback in public/categories/{id}-small.png
        $idSmall = 'categories/' . $category->id . '-small.png';
        if (file_exists(public_path($idSmall))) {
            return asset($idSmall);
        }

        return asset('site/images/kian-product-placeholder.svg');
    }
}

if (!function_exists('kian_news_image_url')) {
    /**
     * Resolves news/content image with disk verification and fallback.
     *
     * @param string|null $filename
     * @return string
     */
    function kian_news_image_url($filename)
    {
        if (!empty($filename) && file_exists(public_path('content/' . $filename))) {
            return asset('content/' . $filename);
        }
        return asset('site/images/kian-news-placeholder.svg');
    }
}

