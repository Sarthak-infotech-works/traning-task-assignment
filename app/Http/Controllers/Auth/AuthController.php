<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Services\OtpService;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  // Register User function
  public function register(Request $request, OtpService $otpService)
  {
    $validator = Validator::make($request->all(), [
      'username' => 'required|string|max:25',
      'email' => 'required|email|max:50',
      'password' => 'required|string|max:50',
    ]);
    if ($validator->fails()) {
      return redirect()->route('login')->with("Error", "User already exists.");
    }
    $user_check = User::where('email', $request->email)->first();
    if ($user_check) {
      return redirect()->route('login')->with("error", "User already exists.");
    }

    // code email verification
    $data = $validator->validated();

    // stroing the signup data in session
    session(['signup_data' => [
      'username' => $data['username'],
      'email' => $data['email'],
      'password' => Hash::make($data['password']),

    ]]);
    $otpService->sendOtp($data['email']);

    // after otp sent
    return redirect()->route('otp-form')
      ->with('Success', "OTP sent to your email");
  }

  public function showRegisterForm()
  {
    return view('content.project.auth.register');
  }

  // showing otp form for register
  public function showOtpForm()
  {
    if (!session()->has('signup_data')) {
      return redirect()->route('register');
    }

    return view('content.project.otp.otp-form');
  }

  // register verify OTP method
  public function verifyOtp(Request $request, OtpService $otpService)
  {
    $validator = Validator::make($request->all(), [
      'email' => 'required|email',
      'otp' => 'required|digits:6',
    ]);
    if ($validator->fails()) {
      return redirect()->route('register')->with('error', $validator->errors());
    }

    $signup_data = session('signup_data');
    if (!$signup_data) {
      return redirect()->route('register');
    }

    $verified = $otpService->verifyOtp(
      $signup_data['email'],
      $request->otp
    );
    if (!$verified) {
      return back()->withErrors(['otp' => 'invalid or expired OTP']);
    }

    // creating user
    User::create([
      'name' => $signup_data['username'],
      'email' => $signup_data['email'],
      'password' => $signup_data['password'],
    ]);

    $otp_check = Otp::where('email', $signup_data['email'])->where('otp', $request->otp)->first();
    $otp_check->delete();

    session()->forget('signup_data');

    return redirect()->route('login')->with("success", "registration successful");
  }

  // resend otp method for register
  public function resendOtp(Request $request, OtpService $otpService)
  {

    $session_data = session('signup_data');
    $new_otp = $otpService->generateOtp($session_data['email']);
    $otpService->resendOtp($session_data['email'], $new_otp);

    return redirect()->route('otp-form')->with("success", "OTP resent successfully . Please check email");
  }


  // login related code below
  // for loading login form
  public function showLoginForm()
  {
    return view('content.project.auth.login');
  }

  // login method
  public function login(Request $request, OtpService $otpService)
  {
    $validator = Validator::make($request->all(), [
      'email' => 'required|string|email',
      'password' => 'required|string'
    ]);
    if ($validator->fails()) {
      return redirect()->route('login')->with("error", $validator->errors());
    }

    $user = User::where('email', $request->email)->first();
    if (!$user || !Hash::check($request->password, $user->password)) {
      return back()->withErrors(['error' => 'Invalid Credentials']);
    }

    // storing the user's login details for temporary purpose
    session([
      'login_user_id' => $user->id,
      'login_email' => $user->email
    ]);

    $otpService->sendOtp($user->email);
    return redirect()->route('login-otp-form')->with('info', "OTP sent to your email");
  }

  // for loading login otp form
  public function showLoginOtpForm()
  {
    if (!session()->has('login_user_id')) {
      return redirect()->route('login');
    }
    return view('content.project.otp.login-otp-form');
  }

  // verify otp method for login
  public function verifyLoginOtp(Request $request, OtpService $otpService)
  {

    $validator = Validator::make($request->all(), [
      'otp' => 'required|digits:6'
    ]);
    if ($validator->fails()) {
      return response()->json(['error' => $validator->errors()]);
    }
    $user_id = session('login_user_id');
    $email = session('login_email');

    if (!$user_id || !$email) {
      return redirect()->route('login');
    }

    if (!$otpService->verifyOtp($email, $request->otp)) {
      return back()->withErrors(['otp' => "invalid or expired OTP"]);
    }

    // login user
    $user = User::find($user_id);
    Auth::login($user);

    // clearing session
    $otp_check = Otp::where('email', $email)->where('otp', $request->otp)->first();
    $otp_check->delete();
    session()->forget(['login_user_id', 'login_email']);

    return redirect('/')->with('success', 'Login Successful');
  }

  // resend otp method for login
  public function resendLoginOtp(Request $request, OtpService $otpService)
  {

    $email = session('login_email');
    $new_login_otp = $otpService->generateOtp($email);
    $otpService->resendOtp($email, $new_login_otp);
    return redirect()->route('login-otp-form')->with("success", "OTP resent successfully . Please check email");
  }


  // logout method
  public function logout(Request $request)
  {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')->with('success', "Logged out successfully");
  }
}
