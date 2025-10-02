<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use Carbon\Carbon;        //date time library
use App\Services\TwilioService;  //services

class OtpController extends Controller
{
    protected $twilio;

    //initialize service
    public function __construct(TwilioService $twilio)
    {
        $this->twilio = $twilio;
    }

    public function index(){
        return view('dashboard');
    }

    public function sendOtp(Request $request)
    {
     
        $request->validate([
            'phone' => 'required|string'
        ]);

        $otp = rand(100000, 999999);

        //store otp(if exist with number it will update else create)
        Otp::updateOrCreate(
            ['phone' => $request->phone],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(5) 
            ]
        );

       //sent otp via twillo service
       $this->twilio->sendOtp($request->phone, $otp);

        session(['phone_number' => $request->phone]);  //store phone

       return redirect('/verify')->with('message','OTP sent');
        // return response()->json(['message' => 'OTP sent successfully']);
    }

      // Verify OTP
    public function verifyOtp(Request $request)
    {
       
        $request->validate([
            'otp' => 'required|string',
            'phone'=> 'required|string'
        ]);

        // find otp
        $otpData = Otp::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->first();
 
        if (!$otpData) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        //check expiry(if now greater than expiry)
        if (Carbon::now()->gt($otpData->expires_at)) {
            return response()->json(['message' => 'OTP expired'], 400);
        }

        // OTP is valid → authenticate or mark verified
        // Example: User::where('phone', $request->phone)->update(['is_verified' => 1]);

        // Delete OTP after verification
        $otpData->delete();

        return redirect('/dashboard')->with('message','OTP verified successfully');
        // return response()->json(['message' => 'OTP verified successfully']);
    }
}
