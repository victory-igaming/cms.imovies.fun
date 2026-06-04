<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Movie;

class Movieblog extends Model
{
    use HasFactory;

    protected $table = 'movieblogs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'movie_id',
        'tmdb_id',   
        'title',
        'category',
        'content',
        'image',
        'director',
        'release_date',
        'genre',
        'profit',
        'author',
        'status',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => 'integer',
        'release_date' => 'date',
    ];


    public function movie() {
        return $this->belongsTo(Movie::class);
    }


}