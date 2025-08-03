<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolesModel extends Model
{
    use HasFactory;
    protected $table = "roles";

    protected $fillable = [
        'name',
        'priority',
        'slug',
    ];

    /**
    * Get the role record associated.
    */
    public function roleModel()
    {
        return $this->hasOne('Modules\Role\Entities\RoleModel');
    }

    /**
    * Get the user record associated.
    */
    public function userModel()
    {
        return $this->hasOne('App\Models\User');
    }
}
