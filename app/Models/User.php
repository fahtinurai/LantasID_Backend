<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Location;
use App\Models\Enrollment;
use App\Models\Training;
use App\Models\Progress;
use App\Models\Certificate;
use App\Models\Mentor;
use App\Models\Consultation;
use App\Models\SuccessStory;
use App\Models\Feedback;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'location_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function trainings()
    {
        return $this->belongsToMany(Training::class, 'enrollments');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function mentorProfile()
    {
        return $this->hasOne(Mentor::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function successStories()
    {
        return $this->hasMany(SuccessStory::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
}
