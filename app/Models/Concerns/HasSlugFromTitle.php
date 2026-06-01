<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * Tự sinh slug SEO-friendly từ một thuộc tính nguồn (mặc định "title", fallback "name")
 * khi slug để trống. Đảm bảo slug là duy nhất (kể cả với bản ghi đã soft-delete).
 *
 * Có thể tuỳ chỉnh nguồn bằng cách khai báo: protected string $slugSource = 'name';
 */
trait HasSlugFromTitle
{
    public static function bootHasSlugFromTitle(): void
    {
        static::saving(function ($model) {
            if (filled($model->slug)) {
                return;
            }

            $source = $model->slugSource ?? (array_key_exists('name', $model->getAttributes()) ? 'name' : 'title');
            $value = $model->resolveSlugSourceValue($source);

            if (filled($value)) {
                $model->slug = $model->generateUniqueSlug(Str::slug($value));
            }
        });
    }

    /**
     * Lấy giá trị chuỗi từ thuộc tính nguồn, xử lý cả trường hợp dịch (mảng locale => giá trị).
     */
    protected function resolveSlugSourceValue(string $source): ?string
    {
        $value = $this->{$source};

        if (is_array($value)) {
            // Ưu tiên locale hiện tại, sau đó tới giá trị đầu tiên có nội dung
            $value = $value[app()->getLocale()] ?? collect($value)->first(fn ($v) => filled($v));
        }

        return is_string($value) ? $value : null;
    }

    /**
     * Thêm hậu tố -2, -3... nếu slug đã tồn tại.
     */
    protected function generateUniqueSlug(string $base): string
    {
        $base = $base !== '' ? $base : Str::random(8);
        $slug = $base;
        $suffix = 1;

        while ($this->slugExists($slug)) {
            $slug = $base . '-' . (++$suffix);
        }

        return $slug;
    }

    protected function slugExists(string $slug): bool
    {
        $query = static::query()->where('slug', $slug);

        // Bỏ qua chính bản ghi đang lưu (khi cập nhật)
        if ($this->exists) {
            $query->whereKeyNot($this->getKey());
        }

        // Tính cả bản ghi đã soft-delete để tránh trùng slug
        if (in_array(SoftDeletes::class, class_uses_recursive($this), true)) {
            $query->withTrashed();
        }

        return $query->exists();
    }
}
