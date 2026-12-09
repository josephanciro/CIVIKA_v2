<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{   
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'scope',
        'category',
        'location',
        'status',
        'start_date',
        'due_date',
        'approved_budget',
        'completion_percentage',
        'latitude',
        'longitude'
    ];
    public function user(){
        return $this -> belongsTo(User::class);
    }
    public function tasks(){
        return $this -> hasMany(Task::class);
    }
    public function phases(){
        return $this -> hasMany(Phase::class)->orderBy('sort_order')->orderBy('id');
    }
    public function files(){
        return $this->hasMany(ProjectFile::class);
    }
    /** People assigned to this project (the creator is the owner, not listed here). */
    public function members(){
        return $this -> belongsToMany(User::class)->withTimestamps();
    }
}

