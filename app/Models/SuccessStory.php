<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SuccessStory extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'content', 'media_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

