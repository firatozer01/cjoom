<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'user_id', 'sector_id', 'name', 'slug', 'logo_path', 'cover_image_path', 'country', 'city',
        'founded_year', 'description', 'description_en', 'website_url', 'main_video_url',
        'phone', 'employee_count', 'brands', 'brands_en', 'contact_name', 'contact_title', 'contact_phone',
        'linkedin_url', 'twitter_url', 'instagram_url', 'facebook_url', 'youtube_channel_url',
        'is_verified', 'is_approved',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_approved' => 'boolean',
    ];

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class)->orderByDesc('published_at');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Content::class)->whereIn('type', ['video', 'interview', 'launch', 'culture'])->orderByDesc('published_at');
    }

    public function owner()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Content::class)->where('type', 'announcement')->orderByDesc('published_at');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'company_follows')->withTimestamps();
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo_path) return null;
        if (str_starts_with($this->logo_path, 'http')) return $this->logo_path;
        return asset('storage/' . $this->logo_path);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (!$this->cover_image_path) return null;
        if (str_starts_with($this->cover_image_path, 'http')) return $this->cover_image_path;
        return asset('storage/' . $this->cover_image_path);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Returns description in current locale, falls back to Turkish if EN not filled. */
    public function getDescriptionLocalizedAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $this->description;
    }

    /** Returns brands in current locale, falls back to Turkish if EN not filled. */
    public function getBrandsLocalizedAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->brands_en)) {
            return $this->brands_en;
        }
        return $this->brands;
    }
}
