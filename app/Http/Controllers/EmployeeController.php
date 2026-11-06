<?php

namespace App\Http\Controllers;

use App\Entities\Team;
use App\Entities\User;
use Illuminate\Http\Request;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function __construct(UserRepository $userRepository)
    {
        $this->user = $userRepository;
        $this->middleware('IsAdmin');
    }

    public function index(Request $request)
    {

        if ($request->has('search') && $request->has('searchFields'))
            $users = $this->user->where('type', 3)->where('id', '!=', 1)->orderBy('created_at', 'desc')->paginate(100);
        else // return empty set
        {
            $users = User::where('type', 3)->where('id', '!=', 1)->orderBy('created_at', 'desc')->paginate(100);
        }


        $searchOptions = [
            'ref_id' => 'IR',
            'fullname' => 'Full Name',
            'mobile' => 'Mobile',
            'national_id' => 'National ID',
            'email' => 'E-mail'
        ];

        return view('system.admins.index')
            ->with('searchOptions', $searchOptions)
            ->with('users', $users);
    }

    public function create()
    {
        return view('system.admins.create');
    }

    public function store(Request $request)
    {

        $this->validate($request, [

            'fullname' => 'required',
            'email' => 'required|email|max:100|unique:users',
            'mobile' => 'required|unique:users|min:11|max:11',

            'gender' => 'required',
            'password' => 'required|min:6',
            'national_id' => 'required|unique:users|min:10|max:15',
            'address' => 'required|min:10|max:150',

            'photo' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_front' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_back' => 'required|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
        ]);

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
            'national_id'
        ]);
        $userData['team_id'] = Team::first()->id;
        $userData['ref_id'] = gen_ref_id();
        $userData['type'] = 3;
        $userData['referrer_id'] = 1;
        $userData['password'] = bcrypt($request->password);

        // Start User Creation Transaction
        try {
            $user = DB::transaction(function () use ($userData, $request) {

                // Create user profile & Auth Info

                $user = \App\Entities\User::create($userData);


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
                return $user->fresh();
                $mobile_otp->update(['verified' => 1]);
            }, 5);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error']);
        }

        if (!is_null($request->permissions)) {
            $arr = [];
            foreach ($request->permissions as $perm) {
                $arr[] = [$perm];
            }
            $user->syncPermissions($arr);
        }

        return redirect(route('admin.employee.index'))->with('flash_message', __('lang.data_has_been_saved'));
    }

    public function edit($id)
    {
        $user = User::findorfail($id);
        return view('system.admins.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'ref_id' => 'required|string|min:4',
            'fullname' => 'required',
            'email' => 'required|email|unique:users,email,' . $request->id,
            'mobile' => 'required|min:9|max:15|unique:users,mobile,' . $request->id,
            'gender' => 'required',
            'national_id' => 'required|min:10|max:15|unique:users,national_id,' . $request->id,
            'address' => 'required|min:10|max:150',
            'photo' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_front' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
            'nid_back' => 'sometimes|mimes:jpeg,bmp,png,jpg,gif|Max:20000',
        ]);
        $user = User::find($request->id);
        if ($request->id == ADMINUID && Auth::id() != ADMINUID) {
            return back()->withErrors([__('lang.Access Denied')]);
        }
        if (User::where('ref_id', $request->ref_id)->where('id', '!=', $request->id)->count() > 0) {
            return back()->withErrors([__('lang.IR not Available')]);
        }
        $user->update($request->except(['password', 'pin_code', 'photo', 'nid_front', 'nid_back']));

        $valid = ['jpg', 'jpeg', 'png', 'gif'];
        if ($request->has('photo')) {
            if ($request->has('photo')) {
                $image = $request->file('photo');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_photo = (public_path() . '/users/' . $user->photo);
                    if (file_exists($file_photo)) {
                        \File::delete($file_photo);
                    }
                    $name_photo = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/users');
                    $image->move($destinationPath, $name_photo);
                    $user->photo = $name_photo;
                    $user->save();
                }
            }
        }
        if ($request->has('nid_front')) {
            if ($request->has('nid_front')) {
                $image = $request->file('nid_front');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_nid_front = (public_path() . '/users/' . $user->nid_front);
                    if (file_exists($file_nid_front)) {
                        \File::delete($file_nid_front);
                    }
                    $name_nid_front = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/users');
                    $image->move($destinationPath, $name_nid_front);
                    $user->nid_front = $name_nid_front;
                    $user->save();
                }
            }
        }
        if ($request->has('nid_back')) {
            if ($request->has('nid_back')) {
                $image = $request->file('nid_back');
                if (in_array(strtolower($image->getClientOriginalExtension()), $valid)) {
                    $file_nid_back = (public_path() . '/users/' . $user->nid_back);
                    if (file_exists($file_nid_back)) {
                        \File::delete($file_nid_back);
                    }
                    $name_nid_back = uniqid() . time() . '.' . $image->getClientOriginalExtension();
                    $destinationPath = public_path('/users');
                    $image->move($destinationPath, $name_nid_back);
                    $user->nid_back = $name_nid_back;
                    $user->save();
                }
            }
        }
        if (!is_null($request->password)) {
            $user->password = bcrypt($request->password);
        }

        if (!is_null($request->permissions)) {
            $arr = [];
            foreach ($request->permissions as $perm) {
                $arr[] = [$perm];
            }
            $user->syncPermissions($arr);
            app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        }
        $user->save();

        return redirect(route('admin.employee.index'))->with('flash_message', __('lang.data_has_been_saved'));
    }
}
