<?php

namespace App\Domains\Exam\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Exam\Enums\QuestionType;

class Question extends Model
{
    protected $fillable = [
        'exam_id',
        'type',
        'question',
        'score',
    ];

    protected $casts = [
        'type' => QuestionType::class,
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }
}
