<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Dịch vụ tổng hợp dữ liệu SEO cho một trang.
 *
 * Gộp theo thứ tự ưu tiên: override > SEO riêng của entity (bảng seo_metas)
 * > tiêu đề/mô tả trang > cấu hình mặc định trong Settings > config/seo.php.
 *
 * Trả về mảng đã sẵn sàng để component <x-seo-meta> render.
 */
class SeoService
{
    /**
     * @param  Model|null  $model     Entity có quan hệ seo() (Page/Service/Project/Post...)
     * @param  array<string, mixed>  $overrides  Ghi đè thủ công: title, description, image, robots...
     * @param  array<int, array{name:string,url:string}>  $breadcrumbs
     * @return array<string, mixed>
     */
    public function resolve(?Model $model = null, array $overrides = [], array $breadcrumbs = []): array
    {
        $seo = ($model && method_exists($model, 'seo')) ? $model->seo : null;

        $title = $overrides['title']
            ?? $this->t($seo?->meta_title)
            ?? $overrides['fallback_title']
            ?? Setting::get('seo_default_title')
            ?? config('seo.title');

        $description = $overrides['description']
            ?? $this->t($seo?->meta_description)
            ?? Setting::get('seo_default_description')
            ?? config('seo.description');

        $image = $overrides['image']
            ?? $this->asset($seo?->og_image)
            ?? $this->asset(Setting::get('seo_default_og_image'));

        $canonical = $overrides['canonical']
            ?? $seo?->canonical_url
            ?? url()->current();

        // robots: noindex toàn site (Settings) hoặc theo từng entity
        $noindex = (bool) (Setting::get('seo_default_noindex') ?: $seo?->robots_noindex);
        $nofollow = (bool) ($seo?->robots_nofollow ?? false);

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $this->t($seo?->meta_keywords),
            'canonical' => $canonical,
            'robots' => ($noindex ? 'noindex' : 'index') . ', ' . ($nofollow ? 'nofollow' : 'follow'),
            'og' => [
                'title' => $this->t($seo?->og_title) ?? $title,
                'description' => $this->t($seo?->og_description) ?? $description,
                'image' => $image,
                'type' => $seo?->og_type ?? config('seo.og_type'),
                'url' => $canonical,
                'site_name' => Setting::get('site_name') ?? config('seo.title'),
                'locale' => config('seo.locale'),
            ],
            'twitter' => [
                'card' => $seo?->twitter_card ?? config('seo.twitter_card'),
            ],
            'ga_id' => Setting::get('google_analytics_id'),
            'json_ld' => $this->buildJsonLd($model, $seo, $title, $description, $breadcrumbs),
        ];
    }

    /**
     * Xây dựng mảng JSON-LD schema.org: Organization + (Article nếu là Post) + BreadcrumbList.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildJsonLd(?Model $model, $seo, ?string $title, ?string $description, array $breadcrumbs): array
    {
        // Nếu entity tự khai báo json_ld -> ưu tiên dùng nguyên văn
        if ($seo && filled($seo->json_ld)) {
            return [$seo->json_ld];
        }

        $graph = [$this->organizationSchema()];

        if ($model instanceof Post) {
            $graph[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $title,
                'description' => $description,
                'datePublished' => optional($model->published_at)->toIso8601String(),
                'dateModified' => optional($model->updated_at)->toIso8601String(),
                'image' => $this->asset($model->featured_image),
                'mainEntityOfPage' => url()->current(),
            ];
        }

        if (! empty($breadcrumbs)) {
            $graph[] = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => collect($breadcrumbs)->values()->map(fn ($b, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $b['name'],
                    'item' => $b['url'],
                ])->all(),
            ];
        }

        return $graph;
    }

    /** @return array<string, mixed> */
    protected function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => Setting::get('seo_organization_name')
                ?? Setting::get('site_name')
                ?? config('seo.organization.name'),
            'url' => url('/'),
            'logo' => $this->asset(Setting::get('seo_organization_logo'))
                ?? $this->asset(Setting::get('logo')),
            'foundingDate' => config('seo.organization.founding_date'),
            'contactPoint' => array_filter([
                '@type' => 'ContactPoint',
                'telephone' => Setting::get('contact_phone'),
                'email' => Setting::get('contact_email'),
                'contactType' => 'customer service',
            ]),
        ];
    }

    /** Lấy giá trị dịch hiện tại (chuỗi) từ thuộc tính translatable */
    protected function t(mixed $value): ?string
    {
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? collect($value)->first(fn ($v) => filled($v));
        }

        return filled($value) ? (string) $value : null;
    }

    /** Chuyển path lưu trong storage thành URL tuyệt đối */
    protected function asset(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
