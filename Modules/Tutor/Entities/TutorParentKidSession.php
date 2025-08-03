<?php

namespace Modules\Tutor\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Parent\Entities\ParentKids;

class TutorParentKidSession extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    public function parentKid()
    {
        return $this->belongsTo(ParentKids::class, 'parent_kid_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}
