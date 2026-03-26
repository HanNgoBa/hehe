<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanHistory extends Model
{
    protected $fillable = [
        'user_id',
        'old_plan_id',
        'new_plan_id',
        'action_type',
        'changed_by',
        'note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function oldPlan()
    {
        return $this->belongsTo(Plan::class , 'old_plan_id');
    }

    public function newPlan()
    {
        return $this->belongsTo(Plan::class , 'new_plan_id');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class , 'changed_by');
    }
}
