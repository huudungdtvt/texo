<?php

namespace App\Models\Concerns;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Gắn quan hệ SEO đa hình (polymorphic) cho model.
 * Một bảng seo_metas dùng chung cho mọi entity (Page/Service/Project/Post...).
 */
trait HasSeoMeta
{
    public function seo(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }

    /**
     * Lấy bản ghi SEO hiện có hoặc tạo mới (chưa lưu) để dùng khi render/ chỉnh sửa.
     */
    public function seoOrNew(): SeoMeta
    {
        return $this->seo ?? $this->seo()->make();
    }

    /**
     * Khi xoá vĩnh viễn model, dọn luôn bản ghi SEO liên quan.
     */
    public static function bootHasSeoMeta(): void
    {
        static::deleting(function ($model) {
            // Chỉ xoá SEO khi xoá thật (không phải soft delete)
            $isForceDeleting = method_exists($model, 'isForceDeleting') ? $model->isForceDeleting() : true;

            if ($isForceDeleting) {
                $model->seo()->delete();
            }
        });
    }
}
