<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Translatable\HasTranslations;

class SeoMeta extends Model
{
    use HasTranslations;

    protected $table = 'seo_metas';

    protected $guarded = ['id'];

    /** Các cột văn bản SEO có dịch (VI/EN) */
    public array $translatable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
    ];

    protected $casts = [
        'robots_noindex' => 'boolean',
        'robots_nofollow' => 'boolean',
        'json_ld' => 'array',
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Giá trị robots meta dạng chuỗi, vd "index, follow" hoặc "noindex, nofollow".
     */
    public function robotsContent(): string
    {
        return implode(', ', [
            $this->robots_noindex ? 'noindex' : 'index',
            $this->robots_nofollow ? 'nofollow' : 'follow',
        ]);
    }
}
