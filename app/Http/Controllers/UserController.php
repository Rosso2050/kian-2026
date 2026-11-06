<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use App\Entities\EventLog;
use App\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
// User login
    public function firstLogin()
    {
        $user = Auth::user();

        $old = $user->old;
        $event = EventLog::where('user_id', $user->id)
            ->where('event_id', 22)->first();

        if (!$old || $event)
            return redirect(WEBSITE_URL);

        return view('frontend.auth.first_login');
    }

    public function flConfirm(Request $request)
    {
        $user = Auth::user();
        $old = $user->old;

        if (!$user)
            return response('???');

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:100',
            'pin' => 'required|min:6|max:6|confirmed',
            'password' => 'required|min:6|max:255|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if (strtolower($user->email) != strtolower($request->email)) {
            $exists = User::where('email', $request->email)->first();
            if ($exists)
                return redirect()
                    ->back()
                    ->withErrors('Email is already used by another user.')
                    ->withInput();
            else
                $user->email = $request->email;
        }
        $user->password = bcrypt($request->password);
        $user->pin = bcrypt($request->pin);

        if ($old) {
            $old->password = sha1($request->password);
            $old->pin = sha1($request->pin);
            $old->save();
        }

        $user->save();

        $eventLog = new \EventLog();
        $eventLog->addEvent($user->id, 22, 1);

        return redirect(WEBSITE_URL);

    }
}