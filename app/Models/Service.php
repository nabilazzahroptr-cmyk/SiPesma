<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // Sub layanan / jenis surat
    public function letterTypes()
    {
        return $this->hasMany(LetterType::class);
    }

    // Admin yang ditugaskan di layanan ini
    public function admins()
    {
        return $this->hasMany(User::class)->where('role', 'admin');
    }

    // Semua permohonan surat di layanan ini
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}