<?php
// app/Models/Opinion.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opinion extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'link',
        'content',
        'type', // 'dosen' atau 'mahasiswa'
        'cover_image',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk mendapatkan URL lengkap gambar cover
    public function getCoverImageUrlAttribute()
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return asset('images/default-opinion-cover.jpg'); // Gambar default
    }
}