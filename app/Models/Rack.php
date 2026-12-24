<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rack extends Model
{
    use HasFactory;

    protected $table = 'racks';

    protected $fillable = [
        'name',
        'status',
    ];

    public function shelves()
    {
        return $this->hasMany(Shelf::class, 'rack_id', 'id');
    }
}
