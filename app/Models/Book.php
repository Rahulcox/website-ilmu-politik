<?php
// app/Models/Book.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'year',
        'ISBN',
        'description',
        'cover_image',
        'file_pdf',
    ];
}