<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubNote extends Model
{
    protected $fillable = ['sub_title', 'desc', 'is_completed', 'note_id'];

    public function note()
    {
        return $this->belongsTo(Note::class);
    }
}
