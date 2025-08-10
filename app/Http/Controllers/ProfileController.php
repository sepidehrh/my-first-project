<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(){
        $user=auth::user();
        return view('profile.edit',compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name'=>'required|string|min:3|max:255|regex:/^[\pL\s]+$/u', 
            'lastname' => 'required|string|min:3|max:255|regex:/^[\pL\s]+$/u',
            'password' => ['nullable', 'string','min:4','regex:/[a-z]/','regex:/[0-9]/'],
        ],
            [
            'name.required' => 'لطفاً نام خود را وارد کنید.',
            'name.min' => 'نام باید حداقل ۳ حرف داشته باشد.',
            'name.regex' => 'نام فقط باید شامل حروف باشد.',
            'lastname.regex' => 'نام خانوادگی فقط باید شامل حروف باشد.',
            'lastname.required' => 'نام خانوادگی الزامی است.',
            'password.regex' => 'رمز عبور باید شامل حروف کوچک، عددباشد.',
            
        ]);

        $user = Auth::user();

        // اگر رمز عبور فعلی وارد شده، آن را بررسی و رمز عبور جدید را ذخیره می‌کنیم
        if ($request->filled('password')) {
            
            $user->password = Hash::make($request->password);
        }

        // به‌روزرسانی نام و نام خانوادگی
        $user->name = $request->name;
        $user->lastname = $request->lastname;
        $user->save();

        return redirect()->route('profile.edit')
        ->with('status', 'اطلاعات شما با موفقیت به‌روزرسانی شد.');
    }
}

    /**
     * Delete the user's account.
     */
    // public function destroy(Request $request): RedirectResponse
    // {
    //     $request->validateWithBag('userDeletion', [
    //         'password' => ['required', 'current_password'],
    //     ]);

    //     $user = $request->user();

    //     Auth::logout();

    //     $user->delete();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return Redirect::to('/');
    // }
// }
