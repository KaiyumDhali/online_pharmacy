<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    use HasFactory;

    protected $table = 'shelfs';

    protected $fillable = [
        'rack_id',
        'name',
        'status',
    ];

    public function rack()
    {
        return $this->belongsTo(Rack::class, 'rack_id', 'id');
    }
}
