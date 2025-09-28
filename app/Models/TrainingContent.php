<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Training;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainingContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_id', 'type', 'title', 'content', 'video_url'
    ];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}

