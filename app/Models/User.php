<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class User extends Authenticatable
{
    public function username()
{
    return 'phone';
}

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, CanResetPassword;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'lastname',
        'phone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * تعریف رابطه بسیاری به بسیاری با مدل Role
     * این رابطه از جدول واسط 'role_user' استفاده می‌کند.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * بررسی اینکه آیا کاربر نقش مشخصی دارد یا خیر.
     * @param string|array $roles
     * @return bool
     */
    public function hasRole(string $roleName): bool
    {
        // اگر ورودی یک رشته بود، آن را به آرایه تبدیل کنید
        //$roles = (array) $roles;
        return $this->roles()->where('name', $roleName)->exists();

        // بررسی کنید آیا نام نقش در مجموعه نقش‌های کاربر وجود دارد
       // return $this->roles->whereIn('name', $roles)->isNotEmpty();
       
    }
    public function isAdmin(): bool
    {
        // چک می‌کند که آیا کاربر دارای نقش 'admin' است
        return $this->hasRole('admin');
    }
}

