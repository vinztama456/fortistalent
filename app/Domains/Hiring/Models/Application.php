<?php

namespace App\Domains\Hiring\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Domains\Hiring\Enums\ApplicationStatus;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'job_position_id',
        'status',
        'applied_at',
    ];

    protected $casts = [
        'status'     => ApplicationStatus::class,
        'applied_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class);
    }
}
