<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnsweredQuestion extends Model
{
    protected $fillable = [
        'user_id',
        'question_id',
    ];

    protected $table = 'answered_questions';


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
