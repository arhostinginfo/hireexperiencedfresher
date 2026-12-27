<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Company extends Model
{
    public const TYPES = ['OEM', 'Tier 1', 'Tier 2', 'Ancillary'];

    protected $fillable = [
        'user_id', 'company_name', 'slug', 'industry_category_id', 'company_type', 'address', 'city', 'state',
        'website', 'contact_person', 'contact_mobile', 'contact_email', 'profile', 'description', 'logo_path',
        'status', 'rejection_reason', 'is_featured',
    ];

    protected $casts = ['is_featured' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (Company $c) {
            $c->slug ??= static::uniqueSlug($c->company_name);
        });
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'company';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(IndustryCategory::class, 'industry_category_id');
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(JobRequirement::class);
    }

    public function shortlists(): HasMany
    {
        return $this->hasMany(CompanyShortlist::class);
    }

    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('status', 'approved');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /** Website link normalised so it always redirects to the official homepage. */
    public function websiteUrl(): ?string
    {
        if (! $this->website) {
            return null;
        }

        return Str::startsWith($this->website, ['http://', 'https://']) ? $this->website : 'https://' . $this->website;
    }

    public function logoUrl(): ?string
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : null;
    }

    public function initials(): string
    {
        return strtoupper(collect(explode(' ', $this->company_name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->join(''));
    }
}
