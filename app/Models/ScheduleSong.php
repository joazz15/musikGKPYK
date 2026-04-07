<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleSong extends Model
{
    protected $table = 'schedule_songs'; // nama tabel

    protected $fillable = ['schedule_id', 'music_id'];

    // Relasi ke Music
    public function music()
    {
        return $this->belongsTo(Music::class, 'music_id');
    }

 public function user() {
        return $this->belongsTo(User::class);
    }
}