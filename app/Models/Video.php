<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'thumbnail',
        'views',
        'last_viewed_at',
    ];
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}

    
