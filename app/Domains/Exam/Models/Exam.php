<?php

namespace App\Domains\Exam\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Field\Models\Field;

class Exam extends Model
{
    protected $fillable = [
        'field_id',
        'title',
        'duration',
        'passing_score',
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }
}
