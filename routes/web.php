<?php
use App\Http\Middleware\CheckAdminRole; 
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SmsPasswordResetController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;



Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/dashboard', function () {
            $user = Auth::user(); // دسترسی به کاربر فعلی           
             return view('dashboard', compact('user'));})->name('dashboard');
});
Route::middleware(['auth', 'admin_check'])->prefix('admin/news')->group(function () {
    // نمایش لیست اخبار در پنل ادمین
    Route::get('/', [NewsController::class, 'adminIndex'])->name('admin.news.index');
    // ایجاد
    Route::get('/create', [NewsController::class, 'create'])->name('admin.news.create');
    Route::post('/', [NewsController::class, 'store'])->name('admin.news.store');
    // ویرایش و به‌روزرسانی
    Route::get('/{news}/edit', [NewsController::class, 'edit'])->name('admin.news.edit');
    Route::put('/{news}', [NewsController::class, 'update'])->name('admin.news.update');
    // حذف
    Route::delete('/{news}', [NewsController::class, 'destroy'])->name('admin.news.destroy');
});

route::prefix('password/reset')->group(function(){

    Route::get('/request', [SmsPasswordResetController::class, 'showRequestForm'])->name('password.reset.request');
    Route::post('/send-code', [SmsPasswordResetController::class, 'sendVerificationCode'])->name('password.reset.send-code');
    Route::get('/verify', [SmsPasswordResetController::class, 'showResetForm'])->name('password.reset.verify');
    Route::post('/post', [SmsPasswordResetController::class, 'resetPassword'])->name('password.reset.post');

});

  Route::prefix('news')->group(function () {
    // آدرس نمایش لیست اخبار
    Route::get('/', [NewsController::class, 'index'])->name('news.index');

    // آدرس نمایش یک خبر خاص
    Route::get('/{news}', [NewsController::class, 'show'])->name('news.show');
});
  
//Auth::routes(['reset' => true]);
//require __DIR__.'/auth.php';





Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

