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
}
