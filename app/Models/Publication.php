<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'created_by',
        'category',
        'slug',
        'title_bs',
        'title_en',
        'description_bs',
        'description_en',
        'author_bs',
        'author_en',
        'publication_year',
        'volume',
        'issue',
        'cover_image_path',
        'pdf_path',
        'external_url',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function localized(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $preferred = $this->getAttribute($field.'_'.($locale === 'en' ? 'en' : 'bs'));

        return filled($preferred) ? $preferred : $this->getAttribute($field.'_bs');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && $this->published_at !== null
            && $this->published_at->isPast();
    }

    public function documentUrl(): ?string
    {
        if ($this->pdf_path) {
            return Storage::disk('public')->url($this->pdf_path);
        }

        return $this->external_url;
    }
}
