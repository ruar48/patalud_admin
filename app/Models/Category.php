<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
     protected $fillable = ['name', 'parent_id','year_level', ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

// App\Models\Category.php

public function parent()
{
    return $this->belongsTo(Category::class, 'parent_id');
}


public function children()
{
    return $this->hasMany(Category::class, 'parent_id');
}


 public function admins()
    {
        return $this->belongsToMany(User::class);
    }



}
