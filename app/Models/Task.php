<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{   
    protected $fillable = [
        'project_id',
        'user_id',
        'phase_id',
        'assigned_to', // user foreign id
        'name',
        'description',
        'status',
        'start_date',
        'due_date',
        'completed_at'
    ];
    public function project(){
        return $this -> belongsTo(Project::class);
    }
    public function phase(){
        return $this -> belongsTo(Phase::class);
    }
    public function user(){
        return $this -> belongsTo(User::class);
    }
    public function assignee(){
        return $this -> belongsTo(User::class, 'assigned_to');
    }
}
