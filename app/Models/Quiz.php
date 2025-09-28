<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\TrainingContent;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_content_id',
        'question',
        'options',
        'correct_answer',
        'explanation',
        'points'
    ];

    protected $casts = [
        'options' => 'array'
    ];

    public function trainingContent()
    {
        return $this->belongsTo(TrainingContent::class);
    }
}
