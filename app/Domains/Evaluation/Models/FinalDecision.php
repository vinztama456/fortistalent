<?php

namespace App\Domains\Evaluation\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Evaluation\Enums\FinalDecisionType;
use App\Domains\Hiring\Models\Application;

class FinalDecision extends Model
{
    protected $fillable = [
        'application_id',
        'decision',
        'notes',
    ];

    protected $casts = [
        'decision' => FinalDecisionType::class,
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
