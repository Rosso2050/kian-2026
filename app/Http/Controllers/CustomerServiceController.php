<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Coupon;
use App\Entities\Follower;
use App\Entities\FreqQuestion;
use App\Entities\Govern;
use App\Entities\Order;
use App\Entities\OrderItem;
use App\Entities\Paycheck;
use App\Entities\Question;
use App\Entities\QuestionCategory;
use App\Entities\Transaction;
use App\Entities\UserCard;
use App\Entities\UserCoupon;
use App\Entities\UserNode;
use App\Entities\Week;
use App\Models\OldSystem;
use App\Models\Promo\DiamondDirectCommissionPromo;
use http\Client\Curl\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class CustomerServiceController extends Controller
{
    public function __construct()
    {
        View::share('menu', $this->adminMenu());
        $this->total = 0;
    }

    public function business_index()
    {
        return view('frontend.business.index');
    }

    public static function get_client_messages()
    {
        $userId = (isset($_SESSION['userid']) ? $_SESSION['userid'] : 0);
        $result = "لا يوجد رسائل";
        $questions = Question::where('user_id', $userId)->get();
        if (count($questions) > 0) {
            $result = '';
            foreach ($questions as $question) {
                $result .= '<div style="direction: rtl;text-align: right;margin-top: 50px">';
                $result .= ((!is_null($question->created_at)) ? $question->created_at : '') . '<br>' . 'الســــــؤال : ';
                if (!is_null($question->freq_question_id)) {
                    $result .= $question->FreqQuestion->question;
                }
                $result .= '<br>';
                $result .= nl2br($question->other);
                $result .= '<br>';
//                $result.='<a class="btn btn-primary" data-src="'.public_path("cust_service/").$question->file.'" data-target="#show_question_file_modal"> عرض الملف المرفق </a>';
                $result .= '<img src="' . Cust_URL . '/' . $question->file . '" style="max-width:400px;max-height:400px">';
                $result .= '<br>';
                $result .= ((!is_null($question->answer_datetime)) ? $question->answer_datetime : '') . '<br>' . 'الاجــــــابة : ';
                $result .= $question->answer;

                $result .= '<br><br><br></div>';
            }

        }
        echo $result;
    }

    public function reload_coupons($user_ref_id)
    {
        $user = \App\Entities\User::where('ref_id', $user_ref_id)->first();
        if (!is_null($user)) {
            //============= get user cards
            $user_cards_product_ids = UserCard::where('user_id', $user->id)->pluck('product_id');
            if (count($user_cards_product_ids) > 0) {
                $user_cards_product_ids = array_unique($user_cards_product_ids->toArray());
            } else {
                echo 'User did not pay packages';
            }
            //============= get coupons of cards ====================
            $all_coupons_ids = [];
            foreach ($user_cards_product_ids as $cards_product_id) {
                $user_card = UserCard::where('product_id', $cards_product_id)->where('user_id', $user->id)->first();
                $product_coupons_ids = Coupon::where('product_id', $cards_product_id)->pluck('id');
                if (count($product_coupons_ids) > 0) {
                    foreach ($product_coupons_ids as $product_coupons_id) {
//                    dd(count(UserCoupon::where('coupon_id',$product_coupons_id)->where('user_id',$user->id)->where('user_card_id',$user_card->id)->get())==0);
                        if (count(UserCoupon::where('coupon_id', $product_coupons_id)->where('user_id', $user->id)->where('user_card_id', $user_card->id)->get()) == 0) {
                            echo 'Coupon Has been revived   <br>';
//                        dd(123);
                            //We need ******
                            // **coupon_id
                            // ** order_id
                            // ** user_card_id
                            // ** user_id
                            // ** status
                            for ($i = 0; $i < 10; $i++) {
                                $new_coupon = new UserCoupon();
                                $new_coupon->coupon_id = $product_coupons_id;
                                $new_coupon->order_id = $user_card->order_id;
                                $new_coupon->user_card_id = $user_card->id;
                                $new_coupon->user_id = $user->id;
                                $new_coupon->status = 0;
                                $new_coupon->save();
                            }
                        } else {
                            echo 'already Exist <br>';
                        }
                    }
                } else {
                    echo 'User does not have any cards';
                }
            }


        } else {
            echo 'User Not Found';
        }


//============= minus used from all and insert rest =====================

    }

    public function get_freq_questions_by_catId($cat_id)
    {
        if (!is_null($cat_id)) {
            return json_encode(FreqQuestion::where('category_id', $cat_id)->where('status', 1)->get());
        }
    }

    public function add_question(Request $request)
    {
        $msg = new \FlashMessages();
        $validation = Validator::make($request->all(), [
            'freq_question_id' => 'required|numeric',
            'file' => 'mimes:jpeg,bmp,png,jpg,gif|Max:4999',
            'other' => 'required|string|min:7|max:500'
        ]);
        $specail = "#[\\~\\<\\>\\<\\/\\~\\`\\!\\#\\$\\%\\^\\&\\*\\{\\}\\[\\]\\|\\:\\;\\/\\\\\\\\]+#";
        if (preg_match($specail, $request->other)) {
            $msg->sticky('<i class="fa fa-check"></i> لا يمكن كتابة الرموز فى رسالتك ', null, $msg::ERROR);
            return redirect()->back();
        }
        if (is_null(FreqQuestion::find($request->freq_question_id))) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        if (!is_null($request->file('file'))) {
            $image = $request->file('file');
            if (!in_array(strtolower($image->getClientOriginalExtension()), ['jpg', 'png', 'jpeg', 'bmp'])) {
                $msg->sticky('<i class="fa fa-check"></i>  JPG - JPEG - PNG  تأكد من رفع ملف صالح', null, $msg::ERROR);
                return redirect()->back();
            }
        }
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        $new_question = new Question();
        $new_question->user_id = $request->user_id;
        $new_question->freq_question_id = $request->freq_question_id;
        $new_question->other = $request->other;
        $new_question->doxid = $request->doxid;


        if (!is_null($request->file('file'))) {
            $image = $request->file('file');
            $name = uniqid() . time() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('cust_service');
            $image->move($destinationPath, $name);
            $new_question->file = $name;
        }
        $new_question->save();

        $msg = new \FlashMessages();

        $msg->sticky('<i class="fa fa-check"></i> تم ارسال الرسالة سيتم التواصل معك فى أقرب وقت ', null, $msg::SUCCESS);
        return redirect()->back();
    }

    public function add_expected_member(Request $request)
    {
        $msg = new \FlashMessages();
        $validation = Validator::make($request->all(), [
            'fullname' => 'required|string',
            'age' => 'required|string',
            'govern' => 'required|string',
            'city' => 'required|string',
            'mobile' => 'required|numeric|digits_between:11,15'
        ]);
        $specail = "#[\\~\\`\\!\\@\\#\\$\\%\\^\\&\\*\\(\\)\\_\\-\\+\\=\\{\\}\\[\\]\\|\\:\\;\\.\\?\\/\\\\\\\\]+#";
        if (preg_match($specail, $request->fullname) || preg_match($specail, $request->age) || preg_match($specail, $request->mobile) || preg_match($specail, $request->city)) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }

        if (is_null(Govern::find($request->govern))) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        } else {
            if (Follower::where('mobile', $request->mobile)->count() > 0 || \App\Entities\User::where('mobile', $request->mobile)->count() > 0) {
                $msg->sticky('<i class="fa fa-check"></i> لا يمكن تسجيل الموبايل اكثر من مرة  ', null, $msg::ERROR);
                return redirect()->back();
            }
            $new_expected_member = new Follower();
            $new_expected_member->fb = $request->fb;
            $new_expected_member->fullname = $request->fullname;
            $new_expected_member->age = $request->age;
            $new_expected_member->mobile = $request->mobile;
            $new_expected_member->govern = $request->govern;
            $new_expected_member->city = $request->city;
//            $new_expected_member->facebook_url=$request->facebook_url;
            $new_expected_member->save();

            $msg = new \FlashMessages();

            $msg->sticky('<i class="fa fa-check"></i>☝☝☝ ( فقط ١٠ دقائق) تم تسجيل بياناتك .. لتأكيد التسجيل شاهد الفيديوهات اللى فوق ☝☝☝ ', null, $msg::SUCCESS);
            return redirect()->back();
        }


    }

    public function admin_index()
    {
        $messages = Question::orderby('updated_at', 'desc')->paginate(100);
        $count = Question::all()->count();
        if (!is_null(Input::get('search'))) {
            $querystringArray = ['search' => Input::get('search')];
            $search = Input::get('search');
            $searchRes = Question::query();
            $searchRes->where('other', 'LIKE', '%' . $search . '%');
            $searchRes->Orwhere('doxid', 'LIKE', '%' . $search . '%');
            $count = $searchRes->count();
            $messages = $searchRes->orderby('updated_at', 'desc')->paginate(100)->appends($querystringArray);
        }
        return view('backend.message.index')
            ->with('title', 'Messages')
            ->with('count', $count)
            ->with('messages', $messages)
            ->with('menu', $this->adminMenu());
    }


    public function insert_governs()
    {
        $govern_list = [
            1 => 'القاهرة',
            2 => 'الجيزة',
            3 => 'القليوبية',
            4 => 'الإسكندرية',
            5 => 'السويس',
            6 => 'الإسماعيلية',
            7 => 'بورسعيد',
            8 => 'الدقهلية',
            9 => 'الشرقية',
            10 => 'المنوفية',
            11 => 'كفر الشيخ',
            12 => 'الغربية',
            13 => 'البحيرة',
            14 => 'دمياط',
            15 => 'الفيوم',
            16 => 'بني سويف',
            17 => 'المنيا',
            18 => 'سوهاج',
            19 => 'قنا',
            20 => 'أسيوط',
            21 => 'الأقصر',
            22 => 'أسوان',
            23 => 'مطروح',
            24 => 'شمال سيناء',
            25 => 'جنوب سيناء',
            26 => 'البحر الأحمر',
            27 => 'الوادي الجديد'
        ];
        foreach ($govern_list as $k => $gov) {
            $n_gov = new Govern();
            $n_gov->name = $gov;
            $n_gov->save();
            dump($n_gov);
        }
    }

    public function negative_bv($ref_id, $bv)
    {
        $week = Week::latest('id')
            ->first();

        $start_date = $week->start_date;
        $end_date = $week->end_date;

        $user = \App\Entities\User::where('ref_id', $ref_id)->first();
        $d = $user
            ->dcIn()
            ->where('cashAmount', 300)
            ->whereBetween('timestamp', [$start_date, $end_date])
            ->addSelect(DB::raw('COUNT(1) as direct_count, SUM(`cashAmount`) as total_cash'))
            ->first();
        dd($d['direct_count'] % 2 == 0);
        $primary_node = $user
            ->nodes()
            ->primary()
            ->first();
        if ($primary_node->isRoot())
            return false;


        $parents = $primary_node
            ->ancestorsAndSelf()
            ->where('uid', '<>', $user->id)
            ->with(['user'])
            ->pluck('uid')
            ->reverse();

        foreach ($parents as $parent) {
            dump($parent);
//            $parent->bvMorphs()
//                ->create([
//                    'type' => 3,
//                    'bv_left' => $parent->position == 1 ? $bv * -1 : 0,
//                    'bv_right' => $parent->position == 2 ? $bv * -1 : 0
//                ]);
        }
//
//        $node = $user->primaryNode;
//        $node->updateParentsBV(($bv-($bv*2)), '-BVSolveBpp', 2);
        dd(1);
    }

    public function admin_send_to_tech($question_id)
    {
        if (!is_null($question_id)) {
            if (!is_null(Question::find($question_id))) {
                $question = Question::find($question_id);
                $question->tech_support_flag = 1;
                $question->save();
                $msg = new \FlashMessages();
                $msg->sticky('<i class="fa fa-check"></i> Message has been sent to Tech.Support.', null, $msg::SUCCESS);
                return redirect()->back();
            }
        }
    }

    public function admin_answer(Request $request)
    {
        $userId = (isset($_SESSION['userid']) ? $_SESSION['userid'] : 0);
        $message = Question::find($request->message_id);
        $message->answer = $request->answer;
        $message->answer_by = $userId;
        $message->answer_datetime = date('Y-m-d h:i:s');
        $message->save();
        return "1";
    }

    function topPaycheck($uid)
    {
        global $dbLink, $week_start;
        $sql = "SELECT SUM(cashAmount) as total_amount, COUNT(1) as total_count, YEARWEEK(CONVERT_TZ(`transactions`.`timestamp`, 'MST','+01:00'), 2) as year_week FROM `transactions` WHERE toId = '$uid' AND type = 5 AND `cashAmount`>0 AND timestamp < '$week_start' GROUP BY YEARWEEK(CONVERT_TZ(`transactions`.`timestamp`, 'MST','+01:00'), 2) ORDER BY total_amount DESC LIMIT 1";
        $result = $dbLink->query($sql);
        return $result->fetch_assoc();
    }

    public function get_users_checks($first_time, $second_time, $release)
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
            $this->exec_stations($thisWeekUser, $first_time, $second_time, $release);
        }
    }

    public function exec_stations($user_id, $first_time, $second_time, $release)
    {
        $highest_total_amount = 49800;
        if ($highest_total_amount > 1500) {
            for ($i = 1500; $i <= $highest_total_amount; $i += 300) {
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

        $check_this_week = $this->getCommission($user->id, $week_start, date("Y-m-d", strtotime("$week_start +7 day")));

        if ($check_this_week <= 0) {
            dump('He Does not have checks ');
            dump('========================');
            return;
        } else {
            dump('Checks This Week : ' . $check_this_week);
        }


        if ($this->gotStationBounce($user->id, $week_start)) {
            dump('Got This Week Bounce Before  ');
            dump('========================');
            return;
        }

        if ($this->is_first_commission($user->id, $week_start)) {
            //--------Get 50% Station Bounce
            if (in_array($check_this_week, $stations)) {
                $this->total += (($check_this_week * $first_time) / 100);
                $first_comm_users[] = $user;
                if ($release == 'true') {
                    $trans = new Transaction();
                    $trans->transId = generateRandomString(10);
                    $trans->type = 7;
                    $trans->fromId = 25;
                    $trans->toId = $user->id;
                    $trans->cashAmount = ($check_this_week * $first_time) / 100;
                    $trans->affecting = 'Station ' . $first_time;
                    $trans->save();
                }
                dump('Got ' . $first_time . ' % ');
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
            if ($twice == 2) {
                $first_comm_users[] = $user;
                $this->total += (($check_this_week * $second_time) / 100);
                if ($release == 'true') {
                    $trans = new Transaction();
                    $trans->transId = generateRandomString(10);
                    $trans->type = 7;
                    $trans->fromId = 25;
                    $trans->toId = $user->id;
                    $trans->cashAmount = ($check_this_week * $second_time) / 100;
                    $trans->affecting = 'Station ' . $second_time;
                    $trans->save();
                }
                dump('Area To get Bounce ' . $second_time . ' %');
                dump('========================');
            } elseif ($twice == 1) {
                $first_comm_users[] = $user;
                $this->total += (($check_this_week * $first_time) / 100);
                if ($release == 'true') {
                    $trans = new Transaction();
                    $trans->transId = generateRandomString(10);
                    $trans->type = 7;
                    $trans->fromId = 25;
                    $trans->toId = $user->id;
                    $trans->cashAmount = ($check_this_week * $first_time) / 100;
                    $trans->affecting = 'Station ' . $first_time;
                    $trans->save();
                }
                dump('got Bounce ' . $first_time . ' %');
                dump('========================');
            } else {
                dump('Got this station more than twice');
                dump('========================');
            }
        }
        dump($this->total);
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
}