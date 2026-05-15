<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'advertisement_id',
        'movie_id',
        'tmdb_id',
        'viewer_id',
        'played_at',
        'duration_watched', 
    ];

    protected $casts = [
        'played_at' => 'datetime',
        'duration_watched' => 'integer',
    ];

    /**
     * Get the advertisement that owns the stat.
     */
    public function advertisement(): BelongsTo
    {
        return $this->belongsTo(Advertisement::class);
    }

    /**
     * Get the movie that owns the stat.
     */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }
}