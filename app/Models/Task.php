<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{   
    protected $fillable = [
        'project_id',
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
    public function user(){
        return $this ->belongsTo(User::class);
    }
}
