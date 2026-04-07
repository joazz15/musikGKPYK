<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Chat;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'last_latitude',
        'last_longitude',
        'last_login_at',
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
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'last_latitude' => 'float',
            'last_longitude' => 'float',
        ];
    }

    // ==============================
    // RELASI CHAT
    // ==============================

    /**
     * Chat yang dikirim user ini
     */
    public function sentChats()
    {
        return $this->hasMany(Chat::class, 'sender_id');
    }

    /**
     * Chat yang diterima user ini
     */
    public function receivedChats()
    {
        return $this->hasMany(Chat::class, 'receiver_id');
    }
}