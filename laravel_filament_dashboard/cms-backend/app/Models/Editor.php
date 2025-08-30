<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Editor extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    public function tasks()
    {
        return $this->hasMany(EditorTask::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
