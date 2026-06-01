<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Response;

/**
 * Sinh sitemap.xml và robots.txt động từ nội dung trong DB.
 * URL tuân theo quy ước route công khai sẽ định nghĩa ở Phase 5.
 */
class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [];

        // Trang chủ
        $urls[] = ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'];

        // Trang danh sách cố định
        foreach (['services', 'projects', 'news'] as $path) {
            $urls[] = ['loc' => url("/{$path}"), 'priority' => '0.8', 'changefreq' => 'weekly'];
        }

        // Trang CMS động
        foreach (Page::query()->where('is_active', true)->get(['slug', 'updated_at']) as $p) {
            $urls[] = ['loc' => url('/' . $p->slug), 'lastmod' => $p->updated_at?->toAtomString(), 'priority' => '0.7'];
        }

        foreach (Service::query()->where('is_active', true)->get(['slug', 'updated_at']) as $s) {
            $urls[] = ['loc' => url('/services/' . $s->slug), 'lastmod' => $s->updated_at?->toAtomString(), 'priority' => '0.7'];
        }

        foreach (Project::query()->where('is_active', true)->get(['slug', 'updated_at']) as $pr) {
            $urls[] = ['loc' => url('/projects/' . $pr->slug), 'lastmod' => $pr->updated_at?->toAtomString(), 'priority' => '0.6'];
        }

        foreach (Post::query()->published()->get(['slug', 'updated_at']) as $post) {
            $urls[] = ['loc' => url('/news/' . $post->slug), 'lastmod' => $post->updated_at?->toAtomString(), 'priority' => '0.6'];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $noindex = (bool) Setting::get('seo_default_noindex');

        $lines = ['User-agent: *'];
        $lines[] = $noindex ? 'Disallow: /' : 'Disallow: /admin';
        $lines[] = '';
        $lines[] = 'Sitemap: ' . url('/sitemap.xml');

        return response(implode("\n", $lines) . "\n")
            ->header('Content-Type', 'text/plain');
    }
}
