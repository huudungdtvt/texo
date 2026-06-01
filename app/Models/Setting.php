<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        // value lưu JSON: hỗ trợ chuỗi, mảng, đối tượng và cả cấu trúc đa ngôn ngữ {"vi":..,"en":..}
        'value' => 'array',
    ];

    public const CACHE_KEY = 'texo.settings';

    /** Xoá cache khi thêm/sửa/xoá setting */
    protected static function booted(): void
    {
        $forget = fn () => Cache::forget(self::CACHE_KEY);
        static::saved($forget);
        static::deleted($forget);
    }

    /** Toàn bộ settings dưới dạng [key => value], có cache */
    public static function all(...$args): mixed
    {
        // Giữ tương thích chữ ký Model::all() khi gọi có tham số
        if (! empty($args)) {
            return parent::all(...$args);
        }

        return Cache::rememberForever(self::CACHE_KEY, function () {
            return parent::query()->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Lấy giá trị một setting theo key (có hỗ trợ "dot" trong giá trị mảng).
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = self::all();

        return data_get($settings, $key, $default);
    }

    /**
     * Đặt giá trị một setting (tạo mới nếu chưa có).
     */
    public static function set(string $key, mixed $value, string $group = 'general'): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group],
        );
    }
}
