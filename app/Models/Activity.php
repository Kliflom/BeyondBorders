<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
    'name', 
    'description', 
    'activity_date', 
    'estimated_cost', 
    'trip_id',
    'category_id',
    
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
