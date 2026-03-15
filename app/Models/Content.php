<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Content extends Model
{
    protected $fillable = [
        'company_id', 'type', 'title', 'title_en', 'description', 'description_en',
        'video_url', 'thumbnail_url', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function scopeVideos(Builder $query): Builder
    {
        return $query->whereIn('type', ['video', 'interview', 'launch', 'culture']);
    }

    public function scopeAnnouncements(Builder $query): Builder
    {
        return $query->where('type', 'announcement');
    }

    public function getEmbedUrlAttribute(): ?string
    {
        if (!$this->video_url) return null;

        // YouTube (watch, short, nocookie, embed)
        if (preg_match('/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $this->video_url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/' . $m[1];
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $this->video_url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return null;
    }

    public function getTypeLabelAttribute(): string
    {
        if (app()->getLocale() === 'en') {
            return match($this->type) {
                'video'        => 'Corporate Video',
                'interview'    => 'CEO Interview',
                'launch'       => 'Product Launch',
                'announcement' => 'Company Announcement',
                'culture'      => 'Company Culture',
                default        => 'Content',
            };
        }

        return match($this->type) {
            'video'        => 'Tanıtım Videosu',
            'interview'    => 'CEO Röportajı',
            'launch'       => 'Ürün Lansmanı',
            'announcement' => 'Şirket Duyurusu',
            'culture'      => 'Kurum Kültürü',
            default        => 'İçerik',
        };
    }

    /** Returns title in current locale, falls back to Turkish if EN not filled. */
    public function getTitleLocalizedAttribute(): string
    {
        if (app()->getLocale() === 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }
        return $this->title;
    }

    /** Returns description in current locale, falls back to Turkish if EN not filled. */
    public function getDescriptionLocalizedAttribute(): ?string
    {
        if (app()->getLocale() === 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $this->description;
    }

    public function isVideo(): bool
    {
        return in_array($this->type, ['video', 'interview', 'launch', 'culture']);
    }
}
