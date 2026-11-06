<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\Finance\Installment;
use App\Entities\Payment;
use App\Entities\Question;
use App\Entities\Transaction;
use App\Entities\User;
use App\Repositories\TransactionRepository;
use http\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Mockery\Exception;

class PaymentController extends Controller
{
    protected $transaction;

    public function __construct(TransactionRepository $transactionRepository)
    {
        $this->middleware('auth_user');
        $this->transaction = $transactionRepository;
    }

    public function dashboard()
    {
        $user = Auth::user();
        $success = $user->SuccessPayments;
        $fail = $user->FailPayments;
        $pending = $user->PendingPayments;
        return view('frontend.payment.dashboard', compact('user', 'success', 'fail', 'pending'));
    }

    public function list()
    {
        $user = Auth::user();
        $all = $user->Payments;

        return view('frontend.payment.index', compact('user', 'all'));
    }

    function callAPI($method, $url, $data)
    {
        $curl = curl_init();
        switch ($method) {
            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'APIKEY: 111111111111111111111',
            'Content-Type: application/json',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        // EXECUTE:
        $result = curl_exec($curl);
        if (!$result) {
            die("Connection Failure");
        }
        curl_close($curl);
        return $result;
    }

    public function create()
    {
        return view('frontend.payment.create');
    }


    public function amount_with_commission($amount)
    {

        $new_amount = ($amount * PAYMOB_COMMISSION) + 3;
        $comm = ($new_amount - $amount) * 1.14;
        return $amount + $comm;
    }

    public function start_new(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1|max:30000'
        ]);
        $card_integration_id = 236027;
        $user = Auth::user();

        $msg = new \FlashMessages();
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: تأكد من ادخال المبلغ بشكل صحيح ', null, $msg::ERROR);
            return redirect()->back();
        }
        $amount = $this->amount_with_commission(intval($request->amount));
        ##################### PayMob auth START ################################
        $data_array = array(
            "api_key" => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SnVZVzFsSWpvaWFXNXBkR2xoYkNJc0ltTnNZWE56SWpvaVRXVnlZMmhoYm5RaUxDSndjbTltYVd4bFgzQnJJam8yTVRRMU5uMC5YRkRGa1lpV1ZhRE9Wa19NOFYxTFRJb2k1MFdVei1YRUVUT0t2V0lMY2RzcjV3R1ppVGVvVkxLZWZYOVowRW9tVTlDTGxWU0hvaGRHc1ZpR0hUYm1KQQ=='
        );
        $make_call = $this->callAPI('POST', 'https://accept.paymobsolutions.com/api/auth/tokens', json_encode($data_array));
        $response = json_decode($make_call, true);

        if (!isset($response['token'])) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: حاول لاحقا ', null, $msg::ERROR);
            return redirect()->back();
        }
#################################################################
        $order_reg_data_array = array(
            "auth_token" => $response['token'],
            "delivery_needed" => "false",
            "amount_cents" => $amount * 100,
            "currency" => "EGP"
        );
        $order_reg_make_call = $this->callAPI('POST', 'https://accept.paymobsolutions.com/api/ecommerce/orders', json_encode($order_reg_data_array));
        $order_reg_response = json_decode($order_reg_make_call, true);

        if (!isset($order_reg_response['id'])) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: حاول لاحقا ', null, $msg::ERROR);
            return redirect()->back();
        }
        //--------------- CREATE RECHARGE ORDER -------------------------------------
        $new_payment = new Payment();
        $new_payment->user_id = $user->id;
        $new_payment->cashAmount = $request->amount;
        $new_payment->amount = $amount;
        $new_payment->paymob_order_id = $order_reg_response['id'];
        $new_payment->save();


        //---------------------------------------------------------------------------
        $card_token_data_array = array(
            "auth_token" => $response['token'],
            "amount_cents" => $amount * 100,
            "expiration" => 3600,
            "order_id" => $order_reg_response['id'],
            "billing_data" => [
                "apartment" => "803",
                "email" => "claudette09@exa.com",
                "floor" => "42",
                "first_name" => "Clifford",
                "street" => "Ethan Land",
                "building" => "8028",
                "phone_number" => "+86(8)9135210487",
                "shipping_method" => "PKG",
                "postal_code" => "01898",
                "city" => "Jaskolskiburgh",
                "country" => "CR",
                "last_name" => "Nicolas",
                "state" => "Utah"]
        ,
            "currency" => "EGP",
            "integration_id" => $card_integration_id,
            "lock_order_when_paid" => "false"
        );
        $card_token_make_call = $this->callAPI('POST', 'https://accept.paymobsolutions.com/api/acceptance/payment_keys', json_encode($card_token_data_array));
        $card_token_response = json_decode($card_token_make_call, true);
        if (!isset($card_token_response['token'])) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: حاول لاحقا ', null, $msg::ERROR);
            return redirect()->back();
        }
        $link = "https://accept.paymobsolutions.com/api/acceptance/iframes/155731?payment_token=" . $card_token_response['token'];
        return redirect($link);
    }

    public function start(Request $request)
    {
        $msg = new \FlashMessages();
        $msg->sticky('<i class="fa fa-check"></i> الدفع متوقف مؤقتا ', null, $msg::ERROR);
        return redirect()->back();


        $validation = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1|max:10000'
        ]);
        $card_integration_id = 159092;
        $user = Auth::user();


        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: تأكد من ادخال المبلغ بشكل صحيح ', null, $msg::ERROR);
            return redirect()->back();
        }
        ##################### PayMob auth START ################################
        $data_array = array(
            "username" => 'rosso',
            "password" => 'DOX01100640000!mh'
        );
        $make_call = $this->callAPI('POST', 'https://accept.paymobsolutions.com/api/auth/tokens', json_encode($data_array));
        $response = json_decode($make_call, true);

        if (!isset($response['token'])) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: حاول لاحقا ', null, $msg::ERROR);
            return redirect()->back();
        }
        ##################### PayMob auth END ################################
        //*********** GET LAST ORDER MERCH ID **************
        $last_order_merch = 99999;
        $all_orders = $this->callAPI('GET', 'https://accept.paymobsolutions.com/api/ecommerce/orders?token=' . $response['token'], '');
        $all_orders = json_decode($all_orders);
        $last_order = null;
        if (isset($all_orders->results)) {
            $last_order = (count($all_orders->results) > 0) ? $all_orders->results[count($all_orders->results) - 1] : null;
        }

        if (!is_null($last_order)) {
            $last_order_merch = $last_order->merchant_order_id;
        }
        //--------------- CREATE RECHARGE ORDER -------------------------------------
        $new_payment = new Payment();
        $new_payment->id = time();
        $new_payment->user_id = $user->id;
        $new_payment->amount = $request->amount;
        $new_payment->save();


        ##################### Make PayMob order START ################################
        $data_array_order = array(
            "amount_cents" => ($request->amount * 100),
            "merchant_order_id" => $new_payment->id
        );

        $make_call_order = $this->callAPI('POST', 'https://accept.paymobsolutions.com/api/ecommerce/orders?token=' . $response['token'], json_encode($data_array_order));
        $response_order = json_decode($make_call_order, true);


        if (!isset($response_order['id']) || !isset($response_order['merchant_order_id'])) {

            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: no merchant ', null, $msg::ERROR);
            return redirect()->back();
        }
        ##################### Make PayMob order END ################################


        ##################### Get PayMob key START ################################
        $data_array_getKey = array(
            "amount_cents" => ($request->amount * 100),
            "merchant_order_id" => $response_order['merchant_order_id'],
            "currency" => 'EGP',
            "card_integration_id" => $card_integration_id
        );
        $make_call_getKey = $this->callAPI('POST', 'https://accept.paymobsolutions.com/api/acceptance/payment_keys?token=' . $response['token'], json_encode($data_array_getKey));
        $response_getKey = json_decode($make_call_getKey, true);
        if (!isset($response_getKey['token'])) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: Card Integration ', null, $msg::ERROR);
            return redirect()->back();
        }

        ##################### Get PayMob key END ################################


        ##################### Make payment START ################################
        $data_array_MakePayment = array(
            "source" => [
                "identifier" => "4987654321098769",
                "sourceholder_name" => "Test Account",
                "subtype" => "CARD",
                "expiry_month" => "05",
                "expiry_year" => "21",
                "cvn" => "123"
            ],
            "billing" => [
                "first_name" => $user['fullname'],
                "last_name" => "man",
                "email" => $user['email'],
                "phone_number" => $user['mobile']
            ],
            "payment_token" => $response_getKey['token']
        );
        $make_call_MakePayment = $this->callAPI('POST', 'https://accept.paymobsolutions.com/api/acceptance/payments/pay', json_encode($data_array_MakePayment));
        $response_MakePayment = json_decode($make_call_MakePayment, true);

        if (!isset($response_MakePayment['redirection_url'])) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        $new_payment->transId = $response_MakePayment['id'];
        $new_payment->save();
        return redirect($response_MakePayment['redirection_url']);
        ##################### Make payment END ################################

    }

    public function finalize(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'dox_id' => 'required|string',
            'prospect_action' => 'required|string'
        ]);
        $user = User::where('ref_id', $request->dox_id)->first();

        $msg = new \FlashMessages();
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
    }

    public function callback()
    {

        $msg = new \FlashMessages();
        $response = \request()->all();
        try {
            if (isset($response['success'])) {
                $dox_payment = Payment::where('paymob_order_id', $response['order'])->first();
                if (is_null($dox_payment)) {
                    $msg->sticky('<i class="fa fa-check"></i>خطأ عام برجاء التواصل مع خدمة العملاء ' . $response['id'], null, $msg::ERROR);
                    return redirect(url('/payment/create'));
                }

                if ($response['success'] == 'true') {
                    $new_trans = new Transaction();
                    $new_trans->transId = 'PayMob_' . $response['id'];
                    $new_trans->fromId = 0;
                    $new_trans->toId = Auth::user()->id;
                    $new_trans->type = 25;
                    $new_trans->cashAmount = $dox_payment->cashAmount;
                    $new_trans->BvAmount = 0.0;
                    $new_trans->hide = 0;
                    $new_trans->affecting = $dox_payment->id;
                    $new_trans->save();
                    $dox_payment->transId = $new_trans->id;
                    $dox_payment->status = 2;
                    $dox_payment->save();
                    $msg->sticky('<i class="fa fa-check"></i> عملية ناجحة تم تحويل الرصيد لحسابك ', null, $msg::SUCCESS);
                    return redirect(url('https://doxllc.com/transactions.php'));
                } else {
                    $dox_payment->status = 1;
                    $dox_payment->save();
                    $msg->sticky('<i class="fa fa-check"></i> عملية غير ناجحة ، بيانات الكارت غير صحيحة ', null, $msg::ERROR);
                    return redirect(url('/payment/create'));
                }
            }
        } catch (Exception $exception) {
            $msg->sticky('<i class="fa fa-check"></i> عملية غير ناجحة - خطأ عام ' . $exception, null, $msg::ERROR);
            return redirect(url('/payment/create'));
        }
        $msg->sticky('<i class="fa fa-check"></i> عملية غير ناجحة ', null, $msg::ERROR);
        return redirect(url('/payment/create'));
    }

}