<?php

namespace Modules\Tutor\Entities;

use Modules\User\Entities\UserDetails;
use Illuminate\Database\Eloquent\Model;
use Modules\Parent\Entities\ParentKids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentTutorWeeklyRoutine extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function tutor()
    {
        return $this->belongsTo(UserDetails::class, 'tutor_id', 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(ParentKids::class, 'student_id');
    }

}
