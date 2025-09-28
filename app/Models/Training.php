<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TrainingContent;
use App\Models\Enrollment;
use App\Models\Location;
use App\Models\User;
use App\Models\Progress;
use App\Models\Certificate;
use App\Models\Feedback;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Training extends Model
{
    use HasFactory;

    protected $fillable = ['location_id', 'title', 'description', 'duration', 'level'];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function contents()
    {
        return $this->hasMany(TrainingContent::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
}
