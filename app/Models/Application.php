<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'letter_type_id',
        'service_id',
        'tracking_code',
        'status',
        'catatan_admin',
        'email_tujuan',
        'form_data',
        'file_attachments',
        'completed_letter_path',
        'verification_hash',
        'last_follow_up_at',
    ];

    protected function casts(): array
    {
        return [
            'form_data' => 'array',
            'file_attachments' => 'array',
            'last_follow_up_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function letterType()
    {
        return $this->belongsTo(LetterType::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}