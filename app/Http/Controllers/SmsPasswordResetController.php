<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Cache;
use Kavenegar\KavenegarApi;
use Kavenegar\Exceptions\ApiException;
use Kavenegar\Exceptions\HttpException;
use Illuminate\Support\Facades\Log;

class SmsPasswordResetController extends Controller
{
    
    public function showRequestForm()
    {
        return view('auth.passwords.sms-request');
    }

    public function sendVerificationCode(Request $request)
    {
    
        $request->validate([
            'phone' => ['required', 'numeric', 'digits:11'],
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'کاربری با این شماره تلفن یافت نشد.']);
        }

        $code = rand(1000, 9999);
        Cache::put('password_reset_code_' . $request->phone, $code, now()->addMinutes(5));

        try {
            $api = new KavenegarApi(env('KAVENEGAR_API_KEY'));
            $api->VerifyLookup($request->phone, $code , null, null,'resetpass', null);
        } catch(ApiException | HttpException $e){
            Log::error('Kavenegar SMS Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'خطا در ارسال پیامک. لطفاً مجدداً تلاش کنید.']);
        }
        
        // شماره تلفن را به صورت پایدار در سشن ذخیره می‌کنیم.
        $request->session()->put('phone', $request->phone);
        
        // فقط با 'status' هدایت می‌کنیم تا از تداخل جلوگیری شود.
        return redirect()->route('password.reset.verify')->with('status', 'کد تأیید به شماره شما ارسال شد.');
    }
    
    public function showResetForm(Request $request)
    {
        if (!$request->session()->has('phone')) {
            return redirect()->route('password.reset.request');
        }
        return view('auth.passwords.sms-reset');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'code' => ['required', 'numeric', 'digits:4'],
            'password' => ['required', 'string', 'min:4', 'regex:/[a-z]/', 'regex:/[0-9]/', 'confirmed'],
        ]);
        
        $phoneNumber = $request->session()->get('phone');
        
        if (!$phoneNumber) {
            return redirect()->route('password.reset.request')->withErrors(['phone' => 'اطلاعات جلسه منقضی شده است. لطفاً مجدداً شروع کنید.']);
        }

        $cachedCode = Cache::get('password_reset_code_' . $phoneNumber);
        
        if (!$cachedCode || $cachedCode != $request->code) {
            Log::warning('Invalid or expired code for phone: ' . $phoneNumber . ' Entered: ' . $request->code . ' Cached: ' . $cachedCode);
            return back()->withErrors(['code' => 'کد وارد شده صحیح نیست یا منقضی شده است.'])->withInput();
        }

        $user = User::where('phone', $phoneNumber)->first();

        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
            Cache::forget('password_reset_code_' . $phoneNumber);
            $request->session()->forget('phone');
            Log::info('Password reset successfully for phone: ' . $phoneNumber);
            return redirect()->route('login')->with('status', 'رمز عبور شما با موفقیت تغییر کرد.');
        }
        
        Log::error('User not found in resetPassword after code verification for phone: ' . $phoneNumber);
        return back()->withErrors(['phone' => 'کاربری با این شماره تلفن یافت نشد.']);
    }
}
