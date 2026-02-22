<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OtpLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin(){
        return view('login');
    }

    public function login(Request $req){

        $req->validate([
            'phone'=>'required',
            'password'=>'required'
        ]);

        $user = User::where('phone',$req->phone)->first();

        if(!$user){
            return back()->with('error','ไม่พบบัญชี');
        }

        if(!Hash::check($req->password,$user->password)){
            return back()->with('error','รหัสผ่านผิด');
        }

        $otp = rand(100000,999999);
        $ref = strtoupper(Str::random(6));   // 🔥 สร้าง ref

        $user->update([
            'otp'=>$otp,
            'otp_expire'=>now()->addMinutes(5)
        ]);

        OtpLog::create([
            'user_id'=>$user->id,
            'otp'=>$otp,
            'ip_address'=>$req->ip()
        ]);

        session([
            'user_id'=>$user->id,
            'phone'=>$user->phone,
            'otp_ref'=>$ref
        ]);

        return redirect('/otp');
    }

    public function showOtp(){
        return view('otp');
    }

    public function verifyOtp(Request $req){

        $user = User::find(session('user_id'));

        if($user->otp != $req->otp){
            return back()->with('error','OTP ไม่ถูกต้อง');
        }

        session(['logged_in'=>true]);

        return redirect('/dashboard');
    }

    public function dashboard(){
        return view('dashboard');
    }

    public function logout(){
        session()->flush();
        return redirect('/login');
    }
}