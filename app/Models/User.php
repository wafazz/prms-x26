<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'membership_level', 'profile_photo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const HIERARCHY = ['silver' => 1, 'gold' => 2, 'platinum' => 3];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isCrewLead(): bool
    {
        return $this->role === 'crew_lead';
    }

    public function isPassenger(): bool
    {
        return $this->role === 'passenger';
    }

    public function canAccess(Resource $resource): bool
    {
        return (self::HIERARCHY[$this->membership_level] ?? 0) >= (self::HIERARCHY[$resource->minimum_membership_level] ?? 0);
    }

    public function resourceUsages()
    {
        return $this->hasMany(ResourceUsage::class);
    }

    public static function crewLeadLimitReached(): bool
    {
        return static::where('role', 'crew_lead')->count() >= 3;
    }
}
