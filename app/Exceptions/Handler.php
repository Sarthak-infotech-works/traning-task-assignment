<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

class Handler extends ExceptionHandler
{
  protected $dontReport = [];

  protected $dontFlash = [
    'current_password',
    'password',
    'password_confirmation',
  ];

  public function render($request, Throwable $e)
  {
    if ($e instanceof ThrottleRequestsException) {

      // for login otp verify
      if ($request->routeIs('login-otp-verify')) {
        return redirect()->route('login')
          ->withErrors([
            'otp' => 'Too many attempts. Please login again. After Some time'
          ]);
      }

      // for register otp verify
      if ($request->routeIs('otp-verify')) {
        return redirect()->route('register')
          ->withErrors([
            'otp' => 'Too many attempts. Please register again. After Some time'
          ]);
      }
      // OTP resend exceeded for register
      if ($request->routeIs('otp-resend')) {
        return back()->withErrors([
          'otp' => 'Too many resend attempts. Please wait before retrying.'
        ]);
      }
      // OTP resend exceeded for login
      if ($request->routeIs('login-otp-resend')) {
        return back()->withErrors([
          'otp' => 'Too many resend attempts. Please wait before retrying.'
        ]);
      }
    }

    return parent::render($request, $e);
  }
}
