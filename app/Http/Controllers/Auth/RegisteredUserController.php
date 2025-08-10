<?php
namespace app\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\View\View; 
use Illuminate\Http\RedirectResponse; 
use App\Providers\RouteServiceProvider;
use Illuminate\Validation\ValidationException;


class RegisteredUserController extends Controller
{
    
    public function create(): View 
    {
        return view('auth.register'); 
    }

    
    public function store(Request $request): RedirectResponse 
    {
        // اعتبارسنجی
        $request->validate([
            'name'=>'required|string|min:3|max:255|regex:/^[\pL\s]+$/u', 
            'lastname' => 'required|string|min:3|max:255|regex:/^[\pL\s]+$/u',
            'phone' => ['required', 'digits:11', 'regex:/^09\d{9}$/', 'unique:users,phone'],
            'password' => ['required','string','min:4','regex:/[a-z]/','regex:/[0-9]/'],
        ],[
            'name.required' => 'لطفاً نام خود را وارد کنید.',
            'name.min' => 'نام باید حداقل ۳ حرف داشته باشد.',
            'name.regex' => 'نام فقط باید شامل حروف باشد.',
            'lastname.regex' => 'نام خانوادگی فقط باید شامل حروف باشد.',
            'lastname.required' => 'نام خانوادگی الزامی است.',
            'phone.required' => 'شماره موبایل الزامی است.',
            'phone.regex' => 'شماره موبایل باید ۱۱ رقم و با 09 شروع شود.',
            'phone.unique' => 'این شماره قبلاً ثبت شده.',
            'password.regex' => 'رمز عبور باید شامل حروف کوچک، عدد.',
        ]);

        // ذخیره در دیتابیس
        $user = User::create([ 
            'name' => $request->name,
           
            'lastname' => $request->lastname, 
            'phone' => $request->phone,     
            'password' => Hash::make($request->password), 
        ]);

        event(new Registered($user)); 
        Auth::login($user);

        return redirect(RouteServiceProvider::HOME); 
    }
}