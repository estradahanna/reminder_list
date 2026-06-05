<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'avatar', 'address', 'gender', 'phone', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && $this->avatar !== 'default.png') {
            return asset('uploads/avatars/' . $this->avatar);
        }
        return asset('images/default-avatar.png');
    }
}
