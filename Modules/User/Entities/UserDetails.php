<?php

namespace Modules\User\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Parent\Entities\TutorProposal;
use Modules\Tutor\Entities\StudentTutorWeeklyRoutine;
use Modules\Tutor\Entities\TutorDivisionCharges;


class UserDetails extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parentProposal()
    {
        return $this->hasMany(TutorProposal::class, 'parent_id', 'user_id');
    }


    public function tutorProposal()
    {
        return $this->hasMany(TutorProposal::class, 'tutor_id', 'user_id');
    }

    public function tutorDivisionCharges()
    {
        return $this->hasMany(TutorDivisionCharges::class, 'tutor_id', 'user_id');
    }

    public function studentTutorWeeklyRoutine()
    {
        return $this->hasMany(StudentTutorWeeklyRoutine::class, 'tutor_id', 'user_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($userDetail) {
            $user = $userDetail->user;

            $prefix = strtoupper(substr($user->type, 0, 3));


            $count = self::where('identification_id', 'LIKE', $prefix . '%')
                ->count();
            $count++;

            $userDetail->identification_id = sprintf('%s0%s', $prefix, $count);
        });
    }
}
