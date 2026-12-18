<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
    'name', 
    'destination', 
    'start_date', 
    'end_date',
    'budget'
    
    ];

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
