<?php

namespace Modules\Parent\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Modules\Tutor\Entities\StudentTutorWeeklyRoutine;

class TutorProposal extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id', 'id');
    }


    /**
     * Define a relationship to StudentTutorWeeklyRoutines.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function studentTutorWeeklyRoutine()
    {
        return $this->hasMany(StudentTutorWeeklyRoutine::class, 'tutor_id', 'tutor_id');
    }
}
