<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Crop extends Model
{
    protected $fillable = [
        'user_id',
        'crop_name',
        'field_name',
        'sowing_date',
        'expected_harvest_date',
        'growth_stage',
        'crop_image',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

