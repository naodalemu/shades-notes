<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use LemonSqueezy\Laravel\Billable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, Billable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_word',
        'profile_style',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function notes(): HasMany {
        return $this->hasMany(Note::class);
    }

    public function teams(): BelongsToMany {
        return $this->belongsToMany(Team::class)->withTimestamps();
    }

    public function ownedTeams(): HasMany {
        return $this->hasMany(Team::class, "owner_user_id");
    }

    public function isProOrHigher() {
        $user = Auth::user();
        if (!$user->subscription()) {
            return false;
        }
        
        return $user->subscription()->hasProduct("708244");
    }

    public function isTeam() {
        $user = Auth::user();
        if ($user->subscribedToVariant(env('VARIANT_ID_TEAM_MONTHLY')) || $user->subscribedToVariant(env('VARIANT_ID_TEAM_YEARLY'))) {
            return $user->subscription()->hasProduct("708244");
        }
        
        return false;
    }



    public function hasReachedNoteLimit() {
       return count(Note::where('user_id', Auth::user()->id)->get()) >= 5;
    }
}
