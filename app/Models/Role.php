<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
     use HasFactory;
    
    // // مشخص کردن جدول
     protected $table = 'roles';

    // // فیلدهای قابل پر شدن
    // protected $fillable = ['name'];

    /**
     * تعریف رابطه بسیاری به بسیاری با مدل User
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
