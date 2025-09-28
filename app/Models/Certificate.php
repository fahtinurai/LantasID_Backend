<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Certificate extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'training_id', 'certificate_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}

