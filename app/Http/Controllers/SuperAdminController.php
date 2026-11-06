<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\OrderItem;
use App\Entities\SiteContent;
use App\Entities\Transaction;
use App\Entities\User;
use App\Entities\UserNode;
use App\Entities\UserRank;
use App\Entities\Week;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('IsAdmin');
    }

    public function matching_release()
    {
        if (BuildingBonusStatus != true) {
            return;
        }
        $week = Week::latest('id')->first();
        $last_week = Week::find($week->id - 1);
        $users = \App\Entities\User::whereHas('userRank', function ($query) use ($week) {
            return $query->where('rank_id', '>=', 2);
        })
            ->with(['userRank', 'directs'])
            ->get();
        foreach ($users as $user) {
            $bonus_affecting_prefix = ($week->id - 1);
            $bonus_schema = BuildingBonus[$user->userRank->rank_id];
            $user_directs = $user->directs;

            //TODO First Level
            $level_1_binary = Transaction::
            whereIntegerInRaw('toId', $user_directs->pluck('id')->toArray())
                ->where('type', 5)
                ->where('timestamp', '>', $last_week->start_date)
                ->sum('cashAmount');
            dump('user_' . $user->id);
            if ($level_1_binary > 0) {
                $level_1_bonus = $level_1_binary * ($bonus_schema[0] / 100);
                $affecting = $bonus_affecting_prefix . '_1';
                $exist = Transaction::where('toId', $user->id)->where('type', 22)->where('affecting', $affecting)->first();
                if (is_null($exist)) {
                    addTransaction(0, $user->id, $level_1_bonus, 0, 22, null, $affecting);
                    checkInstallment($user, $level_1_bonus);
                    dump($level_1_bonus);
                }
            }

            if (count($bonus_schema) > 1) {
                foreach ($bonus_schema as $key => $percent) {
                    $binary = 0;
                    $level_bonus = 0;
                    $ids = [];
                    $level = $key + 1;
                    if ($level > 1) {
                        switch ($level) {
                            case 2:
                            {
                                $level_binary = Transaction::
                                whereIntegerInRaw('toId', user_direct_2_ids($user_directs))
                                    ->where('type', 5)
                                    ->where('timestamp', '>', $last_week->start_date)
                                    ->sum('cashAmount');
                                break;
                            }
                            case 3:
                            {
                                $level_binary = Transaction::
                                whereIntegerInRaw('toId', user_direct_3_ids($user_directs))
                                    ->where('type', 5)
                                    ->where('timestamp', '>', $last_week->start_date)
                                    ->sum('cashAmount');
                                break;
                            }
                            case 4:
                            {
                                $level_binary = Transaction::
                                whereIntegerInRaw('toId', user_direct_4_ids($user_directs))
                                    ->where('type', 5)
                                    ->where('timestamp', '>', $last_week->start_date)
                                    ->sum('cashAmount');
                                break;
                            }
                            case 5:
                            {
                                $level_binary = Transaction::
                                whereIntegerInRaw('toId', user_direct_5_ids($user_directs))
                                    ->where('type', 5)
                                    ->where('timestamp', '>', $last_week->start_date)
                                    ->sum('cashAmount');
                                break;
                            }
                        }

                        //TODO Give Bonus
                        if ($level_binary > 0) {
                            $level_bonus = $level_binary * ($percent / 100);
                            $affecting = $bonus_affecting_prefix . '_' . $level;
                            $exist = Transaction::where('toId', $user->id)->where('type', 22)->where('affecting', $affecting)->first();
                            if (is_null($exist)) {
                                addTransaction(0, $user->id, $level_bonus, 0, 22, null, $affecting);
                                checkInstallment($user, $level_bonus);
                                dump($affecting . ' ' . $level_bonus);
                            }
                        }

                    }

                }
            }

        }
    }

    public function content_index()
    {
        $content = SiteContent::find(1);
        return view('system.site-content.index', compact('content'));
    }

    public function content_update(Request $request)
    {
        $this->validate($request, [
            'slide_1' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'slide_2' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'slide_3' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'slide_4' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'slide_5' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'small_img_1' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'small_img_2' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'small_img_3' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'big_middle_img' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'news_img_1' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'news_img_2' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'news_img_3' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'news1' => 'required|array',
            'news2' => 'required|array',
            'news3' => 'required|array',
            'about_img' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'aboutarticle' => 'required|array',
            'cp_img' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'cparticle' => 'required|array',
            'contact_us_img' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'terms' => 'required|array',
            'followers_img' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
        ]);
//        dd(json_encode($request->news1));
        $imgs = [
            'slide_1',
            'slide_2',
            'slide_3',
            'slide_4',
            'slide_5',
            'small_img_1',
            'small_img_2',
            'big_middle_img',
            'small_img_3',
            'news_img_1',
            'news_img_2',
            'news_img_3',
            'about_img',
            'cp_img',
            'contact_us_img',
            'followers_img_1',
            'followers_img_2',
            'followers_img_3',
            'followers_img_4',
            'followers_img_5',
            'followers_video',
        ];
        $content = !is_null(SiteContent::find(1)) ? SiteContent::find(1) : new SiteContent();
        if ($request->has('logo_video')) {
            $image = $request->file('logo_video');
            if (in_array(strtolower($image->getClientOriginalExtension()), ['gif'])) {
                $file_photo = (public_path() . '/content/' . $content['logo_video']);
                if (file_exists($file_photo)) {
                    \File::delete($file_photo);
                }
                $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                $destinationPath = public_path('/content');
                $image->move($destinationPath, $name_photo);
                $content['logo_video'] = $name_photo;
                $content->save();
            }
        }

        $content->news1 = json_encode($request->news1);
        $content->news2 = json_encode($request->news2);
        $content->news3 = json_encode($request->news3);
        $content->aboutarticle = json_encode($request->aboutarticle);
        $content->cparticle = json_encode($request->cparticle);
        $content->terms = json_encode($request->terms);
        $content->save();
        foreach ($imgs as $img_name) {
            if ($img_name != 'followers_video') {
                $valid = ['jpg', 'jpeg', 'png', 'gif'];
            } else {
                $valid = ['mp4'];
            }
            if ($request->has($img_name)) {
                $image = $request->file($img_name);
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_photo = (public_path() . '/content/' . $content[$img_name]);
                    if (file_exists($file_photo)) {
                        \File::delete($file_photo);
                    }
                    $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/content');
                    $image->move($destinationPath, $name_photo);
                    $content[$img_name] = $name_photo;
                    $content->save();
                }
            }
        }
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function index()
    {
        $totals = [];

        $totals['ESMC Course'] = OrderItem::whereHas('product', function ($q) {
            $q->where('product_code', 'ESMC');
        })->sum('quantity');

        return view('system.index')
            ->with('totals', $totals)
            ->with('title', 'Super Admin');
    }

    public function checks()
    {
        $week = Week::latest('id')->first();

        $expectedRows = collect();
        $expectedTotals = [
            'users' => 0,
            'nodes' => 0,
            'checks' => 0,
            'em_checks' => 0,
            'cash' => 0,
            'cycle' => 0,
            'flash' => 0,
        ];

        $candidates = \App\Entities\UserNodeBv::
        with(['node', 'node.user.primaryNode', 'node.bv'])
            ->where(
                [
                    ['bv_left', '>=', BVActivationFee],
                    ['bv_right', '>=', BVActivationFee]
                ]
            )
            ->whereHas('node', function ($q) {
                $q->whereHas('user');
            })
            ->orWhere('bv_left', '<', 0)
            ->orWhere('bv_right', '<', 0)
            ->get();

        foreach ($candidates as $item) {
            $node = $item->node;
            if (!$node) {
                continue;
            }

            if ($node->active == 0) {
                continue;
            }

            $user = $node->user ?? null;
            if (!$user|| $user->id==ADMINUID|| $user->block==1|| $user->annual_expired==1) {
                continue;
            }

            $result = NewWeeklyCommission($node, $node->bv, true);
            $data = $result[0] ?? [];

            $checkAmount = (float) ($data['check_value']['value'] ?? get_user_binary_check_amount($user));

            $checksToSend = (int)($data['checks_before_max']['value'] ?? 0);
            if ($checksToSend <= 0) {
                continue;
            }

            $emChecks = (int)($data['em_sent']['value'] ?? 0);
            $emCash = (float)($data['em_sent_cash']['value'] ?? 0);
            $cycleChecks = (int)($data['cycle_sent']['value'] ?? 0);
            $flashChecks = (int)($data['flash_sent']['value'] ?? 0);

            $expectedRows->push([
                'user_id' => (int)$user->id,
                'ref_id' => (string)($user->ref_id ?? ''),
                'fullname' => (string)($user->fullname ?? ''),
                'mobile' => (string)($user->mobile ?? ''),
                'team_id' => (int)($user->team_id ?? 0),
                'node_id' => (int)$node->id,
                'node_name' => (int)$node->name,
                'plan' => (string)($data['plan_name']['value'] ?? ''),
                'bv_left' => $node->bv ? (float)$node->bv->bv_left : 0,
                'bv_right' => $node->bv ? (float)$node->bv->bv_right : 0,
                'bv_balance' => (float)($node->bv_balance ?? 0),
                'checks_to_send' => $checksToSend,
                'em_checks' => $emChecks,
                'em_cash' => $emCash,
                'cycle_checks' => $cycleChecks,
                'flash_checks' => $flashChecks,
                'hit_maxout' => array_key_exists('hit_maxout', $data),
                'check_amount' => $checkAmount,
            ]);

            $expectedTotals['users']++;
            $expectedTotals['nodes']++;
            $expectedTotals['checks'] += $checksToSend;
            $expectedTotals['em_checks'] += $emChecks;
            $expectedTotals['cash'] += $emCash;
            $expectedTotals['cycle'] += $cycleChecks;
            $expectedTotals['flash'] += $flashChecks;
        }

        return view('system.super_admin.checks.index')
            ->with('week', $week)
            ->with('expectedRows', $expectedRows)
            ->with('expectedTotals', $expectedTotals);
    }


    public function releaseChecks()
    {

        $now = Carbon::now();
        $current_week = Week::latest('id')->first();
        $current_week->end_date = $now;
#############################################################


        //        die();
        //        $treeView->rebuild_tree(-1, 1);

        $date_format = 'D M j G:i:s T Y';

        $primaryNode = getPrimaryNode(ADMINUID);


        $fetch_start_time = microtime(true);

        $array = \App\Entities\UserNodeBv::
        with(['node', 'node.user.primaryNode', 'node.bv'])
            ->where(
                [
                    ['bv_left', '>=', 30],
                    ['bv_right', '>=', 30]
                ]
            )
            ->whereHas('node', function ($q) {
                $q->whereHas('user');
            })
            ->orWhere('bv_left', '<', 0)
            ->orWhere('bv_right', '<', 0)
            ->get();


        $start_time = new \DateTime();


        $accepted_count = 0;
        $rejected_count = 0;
        $NewWeeklyCommission = [array(), 0];
        $notifiedUserIds = [];
        $smsMessage = 'تم ايداع العمولات الخاصة بك فى حسابك على موقع شركة كيان تيم';
        $holdingReleaseDate = Carbon::now()->addDays(14)->toDateString();
        $holdingByUser = [];
        foreach ($array as $item) {
            $node = $item->node;

            if (!$node) {
                // ممكن تسجل log هنا عشان تعرف أي items ملهاش node
                continue;
            }

//    if ($node->uid == ADMINUID)
//        continue;

            if ($node->active == 0)
                continue;

            $accepted_count++;

            $user = $node->user ?? null; // safe access

            if (!$user|| $user->id==ADMINUID|| $user->block==1) {
                // برضو سجل log أو skip
                continue;
            }

            $b_time = microtime(true);
            $NewWeeklyCommission = NewWeeklyCommission($node, $node->bv, false);
            $data = $NewWeeklyCommission[0];
            $a_time = microtime(true);

            $emCash = (float)($data['em_sent_cash']['value'] ?? 0);
            if ($emCash > 0) {
                $holdingByUser[(int)$user->id] = ($holdingByUser[(int)$user->id] ?? 0) + $emCash;
            }

            if (
                $emCash > 0
                && !in_array((int)$user->id, $notifiedUserIds, true)
                && !empty($user->mobile)
            ) {
                $notifiedUserIds[] = (int)$user->id;
                try {
                    send_sms(2, [$user->mobile], $smsMessage);
                } catch (\Throwable $e) {
                }
            }
        }

        foreach ($holdingByUser as $userId => $amount) {
            $amount = (float)$amount;
            if ($amount <= 0) {
                continue;
            }

            $exists = \App\Entities\Transaction::where('fromId', (int)$userId)
                ->where('toId', -3)
                ->where('type', 1)
                ->where('affecting', $holdingReleaseDate)
                ->exists();

            if ($exists) {
                continue;
            }

            addTransaction((int)$userId, -3, $amount, 0, 1, 0, $holdingReleaseDate);
        }

        //footer dialog
        $end_time = new \DateTime();
        $time_elapsed = date_diff($start_time, $end_time);
        $totals = $NewWeeklyCommission[1];


        $new_week = new Week();
        $new_week->name = $current_week->name + 1;
        $new_week->start_date = $now;
        $new_week->end_date = $now->next(5)
            ->setTime(0, 0, 0);

        $current_week->save();
        $new_week->save();
        foreach (UserRank::where('rank_id', '>', 1)->where('is_active')->get() as $user_rank) {
            $user_rank->updateCaches();
        }
        promo_stations();
        promo_cashback();
        $this->matching_release();
        \Session::flash('flash_message', 'Checks Released! تم اصدار الشيكات');
        return back();
    }

    public function offers()
    {

    }

    public function permissions()
    {
        return view('system.permissions.index')
            ->with('title', 'Roles & Permissions');
    }
}
