<?php

namespace Modules\Tutor\Entities;

use App\Models\User;
use Modules\Subject\Entities\Subject;
use Illuminate\Database\Eloquent\Model;
use Modules\Division\Entities\Division;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TutorSubject extends Model
{
    use HasFactory;

    protected $guarded = [];


    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function class()
    {
        return $this->belongsTo(TutorClass::class, 'user_id', 'user_id')
                    ->whereColumn('tutor_subjects.division_id', 'tutor_classes.division_id');
    }

}
