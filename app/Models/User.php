<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'photos',
        'gender',
        'description',
        'faculty_id',
        'major_id',
        'birthdate',
        'status',    
        'campus'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'photos' => 'array',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    // Relasi dengan Jurusan
    public function major()
    {
        return $this->belongsTo(Major::class);
    }
    // Relasi dengan Match
    public function matches()
    {
        return $this->hasMany(UserMatch::class, 'user_id');
    }

    // Relasi dengan Match untuk yang menyukai user
    public function likedBy()
    {
        return $this->hasMany(UserMatch::class, 'liked_user_id');
    }

    // Relasi dengan Message (Kirim)
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Relasi dengan Message (Terima)
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }
}

