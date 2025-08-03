<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Modules\Notification\Entities\ManageNotification;
use Modules\Parent\Entities\ParentExam;
use Modules\Parent\Entities\ParentExamsStudentsSubjectsMarking;
use Modules\Parent\Entities\ParentKids;
use Modules\Tutor\Entities\TutorClass;
use Modules\Tutor\Entities\TutorDivisionCharges;
use Modules\Tutor\Entities\TutorSubject;
use Modules\Unit\Entities\Institute;
use Modules\User\Entities\UserDetails;
use Modules\Video\Entities\UserVideo;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use HasApiTokens;
    use SoftDeletes;

    protected $table = "users";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'password',
        'profile_pic',
        'type',
        'email_otp',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Get the record from roles table associated with the user.
     */
    public function role()
    {
        return $this->belongsTo('App\Models\RolesModel');
    }
    public function userDetails()
    {
        return $this->hasOne(UserDetails::class);
    }

    public function tutorClasses()
    {
        return $this->hasMany(TutorClass::class);
    }

    public function tutorSubjects()
    {
        return $this->hasMany(TutorSubject::class);
    }

    public function parentKids()
    {
        return $this->hasMany(ParentKids::class, 'user_id', 'id');
    }

    public function tutorDivisionCharges()
    {
        return $this->hasMany(TutorDivisionCharges::class, 'tutor_id', 'user_id');
    }

    public function userVideo()
    {
        return $this->hasMany(UserVideo::class);
    }

    public function parentExam()
    {
        return $this->hasMany(ParentExam::class);
    }

    public function parentKid()
    {
        return $this->hasMany(ParentKids::class);
    }

    public function parentExamStudentSubjectMarkings()
    {
        return $this->hasManyThrough(
            ParentExamsStudentsSubjectsMarking::class,
            ParentKids::class,
            'user_id',
            'parent_kids_id',
            'id',
            'id'
        );
    }

    // Define the relationship for notifications sent by this user
    public function sentNotifications()
    {
        return $this->hasMany(ManageNotification::class, 'from_user_id');
    }

    // Define the relationship for notifications received by this user
    public function receivedNotifications()
    {
        return $this->hasMany(ManageNotification::class, 'to_user_id');
    }
}
