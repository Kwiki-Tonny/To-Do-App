<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskRescheduleLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'task_id',
        'previous_due_at',
        'new_due_at',
        'changed_at',
    ];

    protected $casts = [
        'previous_due_at' => 'datetime',
        'new_due_at' => 'datetime',
        'changed_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
