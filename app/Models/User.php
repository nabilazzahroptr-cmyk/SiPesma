<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nim',
        'nama',
        'email_kampus',
        'password',
        'jurusan',
        'program_studi',
        'jenjang',
        'role',
        'is_active',
        'service_id',
        'face_descriptor',
        'face_lockout_until',
        'face_failed_attempts',
        'lockout_duration_minutes',
        'profile_photo_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'face_descriptor',
    ];

    protected function casts(): array
    {
        return [
            'password'                 => 'hashed',
            'is_active'                => 'boolean',
            'face_lockout_until'       => 'datetime',
            'face_failed_attempts'     => 'integer',
            'lockout_duration_minutes' => 'integer',
        ];
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(LoginLog::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}