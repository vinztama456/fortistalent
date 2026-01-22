<?php

namespace App\Domains\Hiring\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Field\Models\Field;

class JobPosition extends Model
{
    protected $fillable = [
        'field_id',
        'title',
        'description',
        'is_open',
    ];

    protected $casts = [
        'is_open' => 'boolean',
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
