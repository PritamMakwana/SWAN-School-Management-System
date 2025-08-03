<?php

namespace Modules\Tutor\Entities;


use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Division\Entities\Division;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Tutor\Entities\TutorSubject;

class TutorClass extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subjects()
    {
        return $this->hasMany(TutorSubject::class, 'user_id', 'user_id')
            ->whereColumn('tutor_subjects.division_id', 'tutor_classes.division_id');
    }
}
