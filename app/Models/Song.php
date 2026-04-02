<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Song extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'title',
        'album',
        'gender',
        'track_number',
        'release_date',
        'duration',
        'lyrics',
        'popularity',
        'band_id',
    ];

    /**
     * Casts for attributes.
     */
    protected $casts = [
        'release_date' => 'date',
        'duration' => 'integer',
        'popularity' => 'integer',
    ];

    /**
     * Relationship: A song belongs to a band.
     */
    public function band(): BelongsTo
    {
        return $this->belongsTo(Band::class);
    }

    protected $hidden = [
    'created_at',
    'updated_at',
];

public function getDurationFormattedAttribute(): string
{
    return gmdate('i:s', $this->duration / 1000);
}
}
