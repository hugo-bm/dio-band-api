<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Band extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'gender',
    ];

    /**
     * Relationship: A band has many songs.
     */
    public function songs(): HasMany
    {
        return $this->hasMany(Song::class);
    }
}
