<?php

namespace App\Domains\Learning\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Field\Models\Field;

class Module extends Model
{
    protected $fillable = [
        'field_id',
        'title',
        'order_no',
        'is_mandatory',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
