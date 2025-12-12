<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * @var string
     */
    protected $table = 'music_tracks';

    /**
     * The attributes that are mass assignable.
     * These should match the fields you created in your database migration.
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id', // Uncomment this if you implement user authentication
        'title',
        'artist',
        'file_path',
        'album_art_path',
        'created_at',
        'updated_at',
    ];

    /**
     * Define the relationship to the User model (if applicable).
     * Uncomment this if you use the 'user_id' field.
     */
    /*
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    */
}