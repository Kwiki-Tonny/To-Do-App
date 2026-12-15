<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'notification_lead-minutes',
        'default_snooze_minutes',
        'eod_review_time',
        'theme_color',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
