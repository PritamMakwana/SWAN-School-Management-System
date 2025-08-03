<?php

namespace Modules\Parent\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Division\Entities\Division;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ParentKids extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    public function division()
    {
        return Division::where('id', $this->division_id)->first();
    }
    public function divisionEmail()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function divisions()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Parent kid has one relationship with tutorPropsal kids
     */
    public function tutorProposalKid()
    {
        return $this->hasOne(TutorProposalKid::class, 'parent_kid_id');
    }
}
