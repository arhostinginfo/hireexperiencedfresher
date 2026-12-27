<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_CANDIDATE = 'candidate';
    public const ROLE_COMPANY = 'company';

    protected $fillable = ['name', 'email', 'mobile', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = ['is_active' => true];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function candidateProfile(): HasOne
    {
        return $this->hasOne(CandidateProfile::class);
    }

    public function company(): HasOne
    {
        return $this->hasOne(Company::class);
    }

    public function isAdmin(): bool { return $this->role === self::ROLE_ADMIN; }
    public function isCandidate(): bool { return $this->role === self::ROLE_CANDIDATE; }
    public function isCompany(): bool { return $this->role === self::ROLE_COMPANY; }

    /** Mobile number used by the SMS notification channel. */
    public function routeNotificationForSms(): ?string
    {
        return $this->mobile;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_COMPANY => 'company.dashboard',
            default => 'candidate.dashboard',
        };
    }
}
