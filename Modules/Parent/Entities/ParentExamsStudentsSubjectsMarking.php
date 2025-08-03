<?php

namespace Modules\Parent\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParentExamsStudentsSubjectsMarking extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function parentExam()
    {
        return $this->belongsTo(ParentExam::class, 'parent_exam_id');
    }

    public function parentKid()
    {
        return $this->belongsTo(ParentKids::class, 'parent_kids_id');
    }
}
