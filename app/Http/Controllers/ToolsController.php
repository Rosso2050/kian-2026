<?php

namespace App\Http\Controllers;

use App\Entities\Category;
use App\Entities\City;
use App\Entities\Country;
use App\Entities\State;
use App\Entities\Image;
use App\Entities\MobileVerification;
use App\Entities\Notification;
use App\Entities\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;

class ToolsController extends Controller
{
    public function mobile_otp_send()
    {
        $mobile = Input::get('mobile');
        $code = random_int(10000, 99999);
        $check_user = User::where('mobile', $mobile)->first();
        if (!is_null($check_user)) {
            return json_encode(['status' => 0, 'result' => __('lang.mobile used before..')]);
        }
        if (MobileVerification::where('mobile', $mobile)->whereBetween('created_at', [date('Y-m-d') . ' 00:00', date('Y-m-d') . ' 23:59'])->count() > 3) {
            return json_encode(['status' => 0, 'result' => __('تم طلب التأكيد كثيرا .. برجاء المحاولة لاحقا')]);
        }
        $check = MobileVerification::where('mobile', $mobile)->first();
        if (!is_null($check)) {
            if ($check->verified == 1) {
                return json_encode(['status' => 0, 'result' => __('lang.mobile used before..')]);
            } else {
                $check->update(['code' => $code]);
            }
        } else {
            $item = MobileVerification::create([
                'mobile' => $mobile,
                'code' => $code,
            ]);
        }

        send_sms(1, [$mobile], 'OTP IS ' . $code);
        return json_encode(['status' => 1, 'result' => __('lang.Code has been sent')]);

    }

    public function get_governorates()
    {
        $countryId = request('country_id') ?? request('id');
        if (!$countryId) {
            $countryId = 59;
        }
        $states = State::where('country_id', $countryId)->get();
        if ($states->isEmpty() && (int)$countryId !== 59) {
            $country = Country::find($countryId);
            if ($country) {
                $st = State::create([
                    'country_id' => $country->id,
                    'name' => $country->name_ar ?: ($country->name_en ?: 'دولة'),
                    'name_en' => $country->name_en ?: ($country->name_ar ?: 'Country'),
                ]);
                $states = collect([$st]);
            }
        }
        return response()->json($states);
    }

    public function get_cities()
    {
        $countryId = request('country_id') ?? request('id');
        $govId = request('governorate_id') ?? request('state_id');

        $query = City::query();
        if ($countryId) {
            $query->where('country_id', $countryId);
            if ((int)$countryId !== 59) {
                $query->whereNotNull('state_id');
            }
        }
        if ($govId) {
            $query->where(function ($q) use ($govId) {
                $q->where('state_id', $govId)->orWhere('id', $govId);
            });
        }

        $cities = $query->get();

        if ($cities->isEmpty() && $countryId && (int)$countryId !== 59) {
            $country = Country::find($countryId);
            if ($country) {
                $state = State::where('country_id', $countryId)->first();
                $ct = City::create([
                    'country_id' => $country->id,
                    'state_id' => $state ? $state->id : null,
                    'name_ar' => $country->name_ar ?: ($country->name_en ?: 'دولة'),
                    'name_en' => $country->name_en ?: ($country->name_ar ?: 'Country'),
                ]);
                $cities = collect([$ct]);
            }
        }

        return response()->json($cities);
    }
	
    public function privacy_policy()
    {
       return view('site.privacy_policy');
    }

    public function get_related_categories($type)
    {
        return json_encode(Category::where('type', $type)->get(['id', 'name']));
    }

    public function notification_show()
    {
        $user = Auth::user();
//todo disable noti Temp 
        return [];
        $notis = Notification::orderBy('created_at', 'desc')->orderBy('seen', 'asc')->where('user_id', $user->id)->get();

        if (is_null($user) || $notis->count() == 0) {
            return json_encode(['html' => '']);
        }

        $html = '
<div class="table-responsive"><table class="table"><thead><th>' . __('lang.message') . '</th><th>' . __('lang.datetime') . '</th></thead><tbody>';
        foreach ($notis as $noti) {
            $html .= '<tr style="color:' . ($noti->seen == 0 ? 'blue' : 'grey') . '" ><td>' . $noti->message . '</td><td>' . Carbon::parse($noti->created_at)->format('d/m/Y h:i a') . '</td></tr>';
        }
        $html .= '</tbody></table></div> ';
        Notification::where('user_id', $user->id)->update(['seen' => 1]);
        return json_encode(['html' => $html]);
    }

    public function notification_reload_count()
    {
        $user = Auth::user();
        $notis = Notification::where('user_id', $user->id)->where('seen', 0)->count();
        if (is_null($user) || $notis == 0) {
            return 0;
        }

        return $notis;
    }

    public function get_available_nodes()
    {
        $query = Input::get('searchTerm');
        $user = Auth::user();

        $primary_node = $user->primaryNode;
        findInTree($primary_node, $query);
        $data = findInTree($primary_node, $query);

        $array = [];
        foreach ($data as $datum) {
            $node = [
                'id' => $datum->user_id,
                'text' => $datum->ref_id . " (" . $datum->fullname . ")"
            ];
            $array[] = $node;
        }

        return json_encode($array);

    }

    public function logout()
    {
        auth()->logout();
        return redirect('login');
    }

    public function verify_pin_exist()
    {
        $user = Auth::user();
        if (is_null($user->pin)) {
            return 0;
        }
        return 1;
    }

    public function set_pin_code(Request $request)
    {
        $user = Auth::user();
        if (!is_null($user->pin) || ($request->pinCode != $request->pinCode_confirmation)) {
            return back()->withErrors([__('lang.error')]);
        }
        $user->pin = bcrypt($request->pinCode);
        $user->save();
        \Session::flash('flash_message', __('lang.data_has_been_saved'));
        return back();
    }

    public function show_pin_creation_form()
    {
        $html = '<div class="modal-header" style="justify-content: unset;">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h4 id="general_modal_title">' . __('lang.create your PinCode') . '</h4>
            </div>
           <form action="' . route('set_pin_code') . '" method="post" enctype="multipart/form-data">
            <div id="general_modal_body" class="modal-body">
            ' . csrf_field() . '
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="verify-pin">' . __('lang.PinCode') . '</label>
                            <input type="password" class="form-control" 
                                   name="pinCode" id="pinCode" maxlength="6" placeholder="' . __('lang.PinCode') . '" 
                                   required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="verify-pin">' . __('lang.PinCodeConfirm') . '</label>
                            <input type="password" id="pinCode_confirmation" class="form-control" 
                                   name="pinCode_confirmation" maxlength="6" placeholder="' . __('lang.PinCodeConfirm') . '" data-content="Your PIN Code"
                                   required>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" id="pinCode_submit" class="btn btn-danger">' . __('lang.submit') . '</button>
            </div>
            </form>';
        return json_encode($html);
    }

    public function images_pagination($gallery_id)
    {
        $result = Image::where('gallery_id', $gallery_id)->orderBy('updated_at', 'desc')->paginate(25);
        $images = array();
        if ($result) {
            foreach ($result as $image) {
                $images[] = array("id" => $image->id, "url" => url('uploads') . '/thumbs/xs_thumb_' . $image->url);
            }
        }

        return json_encode($images);
    }
}
