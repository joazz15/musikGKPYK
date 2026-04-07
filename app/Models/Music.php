<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Music extends Model
{
    protected $table = 'musics';

    protected $fillable = [
        'title',
        'youtube_link',
        'file',
        'lyrics',
        'uploaded_by'
    ];

    /**
     * Relasi ke User (yang upload lagu)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}