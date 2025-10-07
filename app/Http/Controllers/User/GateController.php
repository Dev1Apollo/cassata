<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\VerifyAccountRequest;
use App\Http\Requests\User\TwoStepVerificationRequest;
use App\Http\Requests\User\ForgotPasswordRequest;
use App\Http\Requests\User\ResetPasswordRequest;
use Session;
use Auth;
use App\Jobs\User\SendVerificationCode;
use App\Jobs\User\SendResetPasswordLink;
use Redirect;
use App\Models\PasswordHistory;
use Illuminate\Support\Facades\Hash;

class GateController extends Controller
{
    //
    public function login()
    {
        if (auth()->check()) {
            return redirect::to('/user/dashboard');
        }
        $title = __('Login');
        return view('user.login')->with(compact('title'));
    }

    public function signin(LoginRequest $request)
    {
        try {
            if ($request->ajax()) {
                if (env('APP_ENV') == "production") {
                    if (auth()->user()->user_type == "super") {
                        $message = __('Logged in successfully');
                        Session::flash('success', $message);
                        $result['url'] = url('/user/dashboard');
                    } else {

                        $message = __('Two Step verification code sent successfully');
                        if (env('APP_ENV') == "production") {
                            $code = rand(100000, 999999);
                        } else {
                            $code = 123456;
                        }
                        
                        $user_id = encrypt(auth()->id());
                        $template = emailTemplate('Verification Code Email');
                        SendVerificationCode::dispatch(toArray(auth()->user()), $template, $code)->onConnection('sync');
                        \Auth::logout();
                        Session::put('twoStepCode', $code);
                        $result['url'] = url('/login?screen=verification&user=' . $user_id);
                    }
                } else {
                    $message = __('Logged in successfully');
                    Session::flash('success', $message);
                    $result['url'] = url('/user/dashboard');
                }
                return response()->json(ajaxSuccessResponse($message, $result), 200);
            }
        } catch (\Exception $e) {
            return exceptionError($e->getMessage());
        }
    }

    public function twoStepVerification(TwoStepVerificationRequest $request)
    {
        $data = $request->all();
        $message = __('Logged in successfully');
        Session::flash('success', $message);
        $userid = decrypt($data['user_id']);
        \Auth::loginUsingId($userid);
        $result['url'] = url('/user/dashboard');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function verifyAccount(Request $request, $userid)
    {
        \Auth::logout();
        $title = __('Verify Account & Change Password');
        return view('user.verify')->with(compact('title', 'userid'));
    }

    public function accountVerification(VerifyAccountRequest $request)
    {
        if ($request->ajax()) {
            $data = $request->all();
            \Auth::logout();
            $userid = decrypt($data['user']);
            $user = User::find($userid);
            $user->password = \Hash::make($data['password']);
            $user->save();
            $message = __('Password has been created successfully. Now you can login');
            Session::flash('success', $message);
            $result['url'] = url('/login');
            return response()->json(ajaxSuccessResponse($message, $result), 200);
        }
    }

    public function forgotPassword(Request $request)
    {
        $title = __('Forgot Password');
        return view('user.forgot_password')->with(compact('title'));
    }

    public function sendResetPasswordLink(ForgotPasswordRequest $request)
    {
        $data = $request->all();
        $user = User::where('username', $data['username'])->first();
        $user_id = encrypt(auth()->id());
        $template = emailTemplate('Reset Password Link');
        SendResetPasswordLink::dispatch(toArray($user), $template)->onConnection('sync');
        $email = $user->email;
        $message = 'We have sent a verification link to your registered email address. if you don\'t receive it in the next few minutes, be sure to check your spam folder';
        Session::flash('success', $message);
        $result['url'] = url('/forgot-password');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function resetPassword(Request $request, $userid)
    {
        \Auth::logout();
        $title = __('Reset Password');
        return view('user.reset_password')->with(compact('title', 'userid'));
    }

    public function resetPasswordUpdate(ResetPasswordRequest $request)
    {
        $data = $request->all();
        \Auth::logout();
        $userid = decrypt($data['user']);
        $user = User::find($userid);

        $previousPasswords = PasswordHistory::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->pluck('password');

        foreach ($previousPasswords as $oldPassword) {
            if (Hash::check($data['password'], $oldPassword)) {
                //throw ValidationException::withMessages(['new_password' => 'You cannot reuse your last 3 passwords.']);
                $message = __('You cannot reuse your last 3 passwords.');
                \Session::flash('error', $message);
                $result['url'] = url('/reset-password/' . $data['user']);
                return response()->json(ajaxSuccessResponse($message, $result), 200);
            }
        }


        $user->password = \Hash::make($data['password']);
        $user->save();

        PasswordHistory::create([
            'user_id' => $user->id,
            'password' => \Hash::make($data['password']), // Save hashed password
        ]);

        $deleteIds = PasswordHistory::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->skip(3) // Skip the latest 3 records
            ->take(PHP_INT_MAX) // Ensure selection of all remaining records
            ->pluck('id'); // Get IDs of records to delete

        // Ensure IDs exist before deleting
        if ($deleteIds->isNotEmpty()) {
            PasswordHistory::whereIn('id', $deleteIds)->delete();
        }

        $message = __('Password has been updated successfully. Now you can login');
        Session::flash('success', $message);
        $result['url'] = url('/login');
        return response()->json(ajaxSuccessResponse($message, $result), 200);
    }

    public function logout()
    {
        Auth::logout();
        Session::flash('success', 'Logged out successfully');
        return redirect('/login');
    }
}