<?php

namespace App\Services;

use App\Mail\TestMail;
use App\Models\Otp;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class OtpService
{
  // generate otp method
  public function generateOtp(string $email)
  {
    $otp = rand(100000, 999999);

    Otp::updateOrCreate(
      [
        'email' => $email,
      ],
      [
        'otp' => $otp,
        'expires_at' => Carbon::now()->addMinute(5),
        'is_used' => false,
      ]
    );

    // storing the otp and expiry time in session
    session([
      'otp' => $otp,
      'otp_expires_at' => now()->addMinutes(5),
    ]);
    return $otp;
  }

  // send otp method
  public function sendOtp($email)
  {
    $otp = $this->generateOtp($email);
    Mail::to($email)->send(new TestMail($otp));
  }

  // verify otp method
  public function verifyOtp($email, $otp)
  {
    $otp_data = Otp::where('email', $email)
      ->where('otp', $otp)
      ->where('is_used', false)
      ->where('expires_at', '>', now())
      ->first();

    if (!$otp_data) {
      return false;
    }
    $otp_data->update(['is_used' => true]);
    $otp_data->save();
    session(['otp_verified_email' => $email]);

    return true;
  }
  // resend otp method
  public function resendOtp($email, $otp)
  {
    Mail::to($email)->send(new TestMail($otp));
  }
}
