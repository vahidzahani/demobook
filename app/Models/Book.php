<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'author', 'publisher', 'category_id', 'cover_image', 'user_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
