<?php

namespace App\Http\Controllers\Auth;

use App\Entities\MobileVerification;
use App\Entities\Rank;
use App\Events\NodeActivated;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationFormRequest;
use App\Providers\RouteServiceProvider;
use App\Entities\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use App\Repositories\RankRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\App;



use \Illuminate\Support\Facades\Auth as Auth;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');

    }
    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Entities\User
     */

    public function register(){
        return view('auth.register');
    }
    public function register_store(\Illuminate\Http\Request $request)
    {
        $this->validate($request,[
            'referrer_id' => 'required|exists:users,id',
            'fullname' => 'required',
            'email' => 'required|email|max:100|unique:users',
            'mobile' => 'required|unique:users|min:11|max:11',
            'team_id' => 'required|required',
            'gender' => 'required',
            'password' => 'required|min:6|confirmed',
            'national_id' => 'required|unique:users|min:10|max:15',
            'address' => 'required|min:10|max:150',
            'heir_name' => 'required',
            'heir_relationship' => 'required',
            'photo' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_front' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_back' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
//            'g-recaptcha-response' => 'required|recaptcha'
        ]);

        $mobile_otp=MobileVerification::where('mobile',$request->mobile)->where('code',$request->mobile_otp)->first();
        if(is_null($mobile_otp)){
            return back()->withInput()->withErrors(['OTP Not Valid رمز تأكيد الموبايل غير صحيح']);
        }
        
        $referrer = User::find($request->referrer_id);

        if (!$referrer)
            return redirect()
                ->back()
                ->withInput()
                ->withErrors('Wrong referer ID. Please double check and try again.');

        $reg_type = $referrer->type;

        if (!in_array($reg_type, [1, 2, 3]))
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['Invalid Referrer.']);




            $photo_file = $request->file('photo');
            if (!in_array(strtolower($photo_file->getClientOriginalExtension()), ['jpg', 'png', 'jpeg', 'bmp'])) {
                return back()->withInput()->withErrors(['JPG - JPEG - PNG  تأكد من رفع ملف صالح']);
            }
        $photo_file = $request->file('photo');
            if (!in_array(strtolower($photo_file->getClientOriginalExtension()), ['jpg', 'png', 'jpeg', 'bmp'])) {
                return back()->withInput()->withErrors(['JPG - JPEG - PNG  تأكد من رفع ملف صالح']);
            }
        $photo_file = $request->file('photo');
            if (!in_array(strtolower($photo_file->getClientOriginalExtension()), ['jpg', 'png', 'jpeg', 'bmp'])) {
                return back()->withInput()->withErrors(['JPG - JPEG - PNG  تأكد من رفع ملف صالح']);
            }

        //Init User data
        $userData = $request->only([
            'fullname',
            'address',
            'country_id',
            'city_id',
            'email',
            'mobile',
            'team_id',
            'gender',
            'national_id',
            'heir_name',
            'heir_relationship'
        ]);

        // Resolve Country Group and wallet currency from selected country
        $countryGroupService = app(\App\Services\CountryGroupService::class);
        $countryGroup = $countryGroupService->getGroupByCountry($request->country_id);

        $userData['country_group_id'] = $countryGroup ? $countryGroup->id : null;
        $userData['wallet_currency_code'] = $countryGroup ? $countryGroup->effective_wallet_currency_code : 'EGP';
        $userData['ref_id'] = gen_ref_id();
        $userData['type'] = 1;
        $userData['referrer_id'] = $referrer->id;
        $userData['password'] = bcrypt($request->password);

        $specail = "#[\\~\\<\\>\\<\\/\\~\\`\\!\\#\\$\\%\\^\\&\\*\\{\\}\\[\\]\\|\\:\\;\\/\\\\\\\\]+#";
        if (preg_match($specail, $request->fullname) ||preg_match($specail, $request->address) || preg_match($specail, $request->heir_name)) {

            return back()->withInput()->withErrors(['لا يمكن كتابة رموز']);
        }
        // Start User Creation Transaction
        try {
            $user = DB::transaction(function () use ($userData, $referrer,$request,$mobile_otp, $countryGroup) {

                // Create user profile & Auth Info
                $user = \App\Entities\User::create($userData);

                if ($countryGroup) {
                    \App\Entities\UserCountryGroupHistory::create([
                        'user_id' => $user->id,
                        'old_country_group_id' => null,
                        'old_country_group_code' => null,
                        'old_wallet_currency_code' => null,
                        'new_country_group_id' => $countryGroup->id,
                        'new_country_group_code' => $countryGroup->code,
                        'new_wallet_currency_code' => $countryGroup->effective_wallet_currency_code,
                        'effective_from' => now(),
                        'changed_by' => null,
                        'reason' => 'عضو جديد - تحديد الدولة والمجموعة عند التسجيل',
                        'change_source' => 'registration',
                    ]);
                }


                //TODO NID & Photo
                $image_photo = $request->file('photo');
                $photo = uniqid() . time() . '.' . $image_photo->getClientOriginalExtension();
                $destinationPath = public_path('/users');
                $image_photo->move($destinationPath, $photo);
                $user->photo = $photo;
                //====================================
                $image_nid_front = $request->file('nid_front');
                $nid_front = uniqid() . time() . '.' . $image_nid_front->getClientOriginalExtension();
                $destinationPath = public_path('/users');
                $image_nid_front->move($destinationPath, $nid_front);
                $user->nid_front = $nid_front;
                //====================================
                $image_nid_back = $request->file('nid_back');
                $nid_back = uniqid() . time() . '.' . $image_nid_back->getClientOriginalExtension();
                $destinationPath = public_path('/users');
                $image_nid_back->move($destinationPath, $nid_back);
                $user->nid_back = $nid_back;
                $user->save();
                // Create Nodes

                    $user->createBinaryNodes();
//                    $role = $this->role->find(2);
                    $role = Role::find(5);




                // Add Roles
                $user->roles()
                    ->attach($role);

                $baseRank = Rank::find(1);

                $user->addRank($baseRank, true);

                return $user->fresh();
                $mobile_otp->update(['verified'=>1]);
            }, 5);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error']);
        }

        //User Created, auto login and redirect to homepage.

            Auth::login($user);



        $response = redirect('/');

        if (App::runningUnitTests())
            $response->with('user_id', $user->id);

        return $response;
    }

    // API
    public function checkRefId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'refr_id' => 'required|min:3|max:255',
        ]);

        if ($validator->fails()) {
            return response('Input not valid.', 404);
        }

        $user = $this->user->findByField('ref_id', $request->refr_id, ['type', 'fullname']);

        if ($user->count() !== 1)
            return response('User not found', 404);

        return $user->first();
    }
}
