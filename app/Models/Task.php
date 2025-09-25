<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enum\TaskPriorityEnum;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Task extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'priority', 'user_id'];
    protected $casts = [
        'priority' => TaskPriorityEnum::class
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPriorityLabelAttribute(): string
    {
        return TaskPriorityEnum::from($this->priority)->label();
    }  
    
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeOrderByPriority($query)
    {
        return $query->orderBy('priority', 'desc');
    }



    
}
