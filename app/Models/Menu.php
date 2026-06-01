<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Menu extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = ['id'];

    public array $translatable = ['label'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort_order');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLocation($query, string $location)
    {
        return $query->where('location', $location);
    }

    /** Chỉ lấy các mục gốc (không có cha), kèm con đã sắp xếp */
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id')->orderBy('sort_order');
    }

    /**
     * Tính URL thực tế của mục menu dựa theo type:
     * - page  : link tới trang CMS qua slug
     * - route : link tới route có tên (nếu tồn tại)
     * - custom: dùng url tự nhập (mặc định "#")
     */
    public function getResolvedUrlAttribute(): string
    {
        return match ($this->type) {
            'page' => $this->page ? url('/' . ltrim($this->page->slug, '/')) : '#',
            'route' => ($this->route_name && \Illuminate\Support\Facades\Route::has($this->route_name))
                ? route($this->route_name)
                : '#',
            default => $this->url ?: '#',
        };
    }
}
