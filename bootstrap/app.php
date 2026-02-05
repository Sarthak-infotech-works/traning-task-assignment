<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\LocaleMiddleware;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;


return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    commands: __DIR__ . '/../routes/console.php',
    health: '/up',
  )
  ->withMiddleware(function (Middleware $middleware) {
    $middleware->web(append: [
      LocaleMiddleware::class,
    ]);
    $middleware->alias([
      'throttle' => ThrottleRequests::class,
    ]);
  })
  ->withExceptions(function ($exceptions) {
    $exceptions->render(function (TooManyRequestsHttpException $e, Request $request) {

      $route_name = Route::currentRouteName();
      //  Register OTP verify
      // $request->routeIs('otp-verify')
      if ($route_name === 'otp-verify') {
        return redirect()
          ->route('register')
          ->with('error', 'Too many OTP attempts. Please register after some time ');
      }

      // 🔹 Login OTP verify
      if ($route_name === 'login-otp-verify') {
        return redirect()
          ->route('login')
          ->with('error', 'Too many login attempts. Please login after some time');
      }

      // Resend OTP for register
      if ($route_name === 'otp-resend') {
        return redirect()
          ->route('register')
          ->with('error', 'Please wait before requesting another OTP.');
      }

      // Resend otp for login
      if ($route_name === 'login-otp-resend') {
        return redirect()
          ->route('login')
          ->with('error', 'Please wait before requesting another OTP.');
      }

      // fallback
      return response('Too many requests', Response::HTTP_TOO_MANY_REQUESTS);
    });
    //
  })->create();
