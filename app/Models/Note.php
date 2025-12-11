<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
 //   use SoftDeletes;
    protected $fillable = ['title', 'desc', 'is_completed', 'user_id'];

    public function subNotes()
    {
        return $this->hasMany(SubNote::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
