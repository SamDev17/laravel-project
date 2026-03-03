<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable {
    public function teams() {
        return $this->belongsToMany(Team::class);
    }

    public function ledTeams() {
        return $this->hasMany(Team::class,'leader_id');
    }

    public function projects() {
        return $this->hasMany(Project::class,'teacher_id');
    }

    public function tasks() {
        return $this->hasMany(Task::class);
    }
}

