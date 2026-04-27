<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Category;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'grade_level',
        'section',
        'teacher_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // If user is a student, get their teacher
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // If user is a teacher, get all their students
    public function students()
    {
        return $this->hasMany(User::class, 'teacher_id');
    }

    public function categories()
{
    return $this->belongsToMany(Category::class);
}
}
