<?php

namespace Modules\Notification\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageNotification  extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Relationship: A notification belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Define the relationship to the from_user
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    // Define the relationship to the to_user
    public function toUser()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
