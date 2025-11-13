<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ebook extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'description',
        'cover_image',
        'file_path',
        'category',
        'publication_year',
        'publisher',
        'downloads',
    ];
}
