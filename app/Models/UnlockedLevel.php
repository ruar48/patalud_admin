<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnlockedLevel extends Model
{
      protected $fillable = [
        'user_id',
        'category',
        'level',
        'stars',
        'points',
    ];

    // In UnlockedLevel.php
public function user()
{
    return $this->belongsTo(\App\Models\User::class);
}

public function categoryModel()
{
    return $this->belongsTo(\App\Models\Category::class, 'category');
}

}
