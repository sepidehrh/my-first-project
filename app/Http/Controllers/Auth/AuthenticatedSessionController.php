<?php
namespace App\Http\Controllers\Auth;

use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends controller
{
    public function create(): View 
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
  
   // اعتبارسنجی اطلاعات ورودی
        $credentials = $request->validate([
            'phone' => ['required', 'regex:/^09\d{9}$/'],
            'password' => ['required', 'string'],
        ], [
            'phone.required' => 'شماره موبایل الزامی است.',
            'phone.regex' => 'فرمت شماره موبایل صحیح نیست. باید با 09 شروع شود و 11 رقم باشد.',
            'password.required' => 'رمز عبور الزامی است.',
        ]);

       
        if (Auth::attempt(['phone' => $credentials['phone'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            // بازسازی سشن برای جلوگیری از Session Fixation
            $request->session()->regenerate();

            // اضافه کردن پیام خوش آمدگویی به سشن (اختیاری)
            $request->session()->flash('welcome_message', 'ورود شما با موفقیت انجام شد! خوش آمدید.');

            // ریدایرکت به مسیر مورد نظر بعد از ورود موفق
            return redirect()->intended(RouteServiceProvider::HOME); // مسیر صحیح ریدایرکت
        }

        // اگر ورود ناموفق بود، خطا را به صفحه قبل برگردانید
        throw ValidationException::withMessages([
            'phone' => 'شماره موبایل یا رمز عبور اشتباه است.',
        ]);
    }

    /**
     * خروج کاربر از برنامه.
     */
    public function destroy(Request $request): RedirectResponse // متد خروج پیش فرض Breeze
    {
        Auth::guard('web')->logout(); // خروج از گارد 'web'

        $request->session()->invalidate(); // باطل کردن سشن فعلی

        $request->session()->regenerateToken(); // بازسازی توکن CSRF

        return redirect('/'); // ریدایرکت به صفحه اصلی
    }
}
    