<?php

namespace Modules\Division\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Parent\Entities\ParentKids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Division extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function parentKids()
    {
        return $this->hasMany(ParentKids::class);
    }
}
