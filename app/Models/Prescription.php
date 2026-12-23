<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'prescription_date' => 'date',
        'has_controlled_drug' => 'boolean',
    ];
}
