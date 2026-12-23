<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delegation extends Model
{
    protected $fillable = ['manager_id', 'delegate_id', 'start_date', 'return_date'];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function delegate()
    {
        return $this->belongsTo(User::class, 'delegate_id');
    }
}
