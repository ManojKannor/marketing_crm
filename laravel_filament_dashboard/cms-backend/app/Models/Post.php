<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'editor_id',
        'task_id',
        'title',
        'content',
        'media_url',
        'type',
        'status',
        'admin_feedback'
    ];

    public function editor()
    {
        return $this->belongsTo(Editor::class);
    }

    public function task()
    {
        return $this->belongsTo(EditorTask::class, 'task_id');
    }
}
