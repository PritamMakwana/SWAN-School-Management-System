<?php

namespace Modules\Tutor\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Division\Entities\Division;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\User\Entities\UserDetails;

class TutorDivisionCharges extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    /**
     * Relationship with UserDetails (Tutor).
     */
    public function tutor()
    {
        return $this->belongsTo(UserDetails::class, 'tutor_id', 'user_id');
    }

    /**
     * Relationship with Division.
     */
    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
}
