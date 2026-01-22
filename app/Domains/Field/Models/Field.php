<?php

namespace App\Domains\Field\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Hiring\Models\JobPosition;
use App\Domains\Learning\Models\Module;
use App\Domains\Exam\Models\Exam;

class Field extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function jobPositions()
    {
        return $this->hasMany(JobPosition::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
