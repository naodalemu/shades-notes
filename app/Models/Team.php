<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    /** @use HasFactory<\Database\Factories\TeamFactory> */
    use HasFactory;

    protected $fillable = [
        "name",
        "rules"
    ];

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function notes(): BelongsToMany {
        return $this->belongsToMany(Note::class)->withTimestamps();
    }
}
