<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    protected $fillable = ['employee_name', 'manager_id', 'status', 'decided_by'];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }
}
