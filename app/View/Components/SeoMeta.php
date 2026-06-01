<?php

namespace App\View\Components;

use App\Services\SeoService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\Component;

/**
 * Component render toàn bộ thẻ SEO cho <head>:
 * title, description, canonical, robots, Open Graph, Twitter Card, JSON-LD, GA.
 *
 * Cách dùng trong layout của theme:
 *   <x-seo-meta :model="$page" :overrides="['title' => 'Tuỳ chỉnh']" :breadcrumbs="$crumbs" />
 */
class SeoMeta extends Component
{
    public array $seo;

    /**
     * @param  array<string, mixed>  $overrides
     * @param  array<int, array{name:string,url:string}>  $breadcrumbs
     */
    public function __construct(?Model $model = null, array $overrides = [], array $breadcrumbs = [])
    {
        $this->seo = app(SeoService::class)->resolve($model, $overrides, $breadcrumbs);
    }

    public function render(): View|Closure|string
    {
        return view('components.seo-meta');
    }
}
