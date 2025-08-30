<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorTask extends Model
{
    protected $fillable = ['editor_id', 'title', 'description', 'status'];

    public function editor()
    {
        return $this->belongsTo(Editor::class);
    }

    public function post()
    {
        return $this->hasOne(Post::class, 'task_id');
    }
}
