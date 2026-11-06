<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\EsmcPackage;
use App\Entities\Product;
use App\Entities\User;
use App\Entities\UserCourse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;

class EsmcController extends Controller
{
    public function __construct()
    {
        View::share('menu', $this->adminMenu());
    }

    public function admin_index()
    {
        $esmc_packages = EsmcPackage::all()->pluck('product_id')->toArray();
        $users = User::whereHas('orders', function ($q) use ($esmc_packages) {
            $q->where('timestamp','>',Carbon::now()->subMonth(20))->whereHas('items', function ($item_q) use ($esmc_packages) {
                $item_q->whereIn('product_id', $esmc_packages);
            });
        })
            ->with('orders.items.product:id,product_name')
            ->get(['id','ref_id','fullname','mobile'])
            ->take(10000)
            ->sortByDesc(function ($order) {
                return $order->timestamp;
            });


        return view('backend.esmc_users.index')
            ->with('title', 'ESMC Users')
            ->with('users', $users)
            ->with('menu', $this->adminMenu());
    }

    public function new_courses_index()
    {
        $new_couses_ids = [9527,9528,9529];
        $users = User::whereHas('orders', function ($q) use ($new_couses_ids) {
            $q->whereHas('items', function ($item_q) use ($new_couses_ids) {
                $item_q->whereIn('product_id', $new_couses_ids);
            });
        })
            ->with('orders.items.product')
            ->get()
            ->sortByDesc(function ($order) {
                return $order->timestamp;
            });


        return view('backend.esmc_users.index')
            ->with('title', 'New Courses Users')
            ->with('users', $users)
            ->with('menu', $this->adminMenu());
    }
    public function admin_give_cert($user_id)
    {
        $user=User::find($user_id);
        $user->esmc_certificate=date('d M Y');$user->save();
        return json_decode(1);

    }

    public function delete_user_course($user_course_id){
        $user_course=UserCourse::find($user_course_id);
        $msg = new \FlashMessages();
        if(!is_null($user_course)){
            $user_course->delete();
        }
        $msg->sticky('<i class="fa fa-check"></i> تم حذف الكورس من المستخدم     ' , null, $msg::SUCCESS);
        return redirect()->back();
    }
    public function cert_user_course($user_course_id){
        $user_course=UserCourse::find($user_course_id);
        $msg = new \FlashMessages();
        if(!is_null($user_course)){
            $user_course->cert_date=date('d M Y');$user_course->save();
        }
        $msg->sticky('<i class="fa fa-check"></i> تم اصدار الشهادة للكورس      ' , null, $msg::SUCCESS);
        return redirect()->back();
    }
    public function add_user_course(Request $request)
    {
        $validation=Validator::make($request->all(), [
            'userId'=>'required|numeric',
            'student_name'=>'required|string',
            'course_id'=>'required|numeric',
            ]);
        $msg = new \FlashMessages();
        if ($validation->fails()) {
            $msg->sticky('<i class="fa fa-check"></i> هناك خطأ عام :: برجاء التأكد من المدخلات ', null, $msg::ERROR);
            return redirect()->back();
        }
        if (UserCourse::where('user_id',$request->userId)->where('student_name',$request->student_name)->where('course_id',$request->course_id)->count()>0) {
            $msg->sticky('<i class="fa fa-check"></i> لا يمكن تكرار نفس الكورس لنفس الاسم  ', null, $msg::ERROR);
            return redirect()->back();
        }
        $new_item=new UserCourse();
        $new_item->user_id=$request->userId;
        $new_item->course_id=$request->course_id;
        $new_item->student_name=$request->student_name;
        $new_item->save();
        $msg->sticky('<i class="fa fa-check"></i> تم اضافة الكورس الى المستخدم     ' , null, $msg::SUCCESS);
        return redirect()->back();
    }
}