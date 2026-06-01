<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSettings;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Setting;
use App\Models\User;
use App\Services\SeoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_tra_ve_sitemap(): void
    {
        $res = $this->get('/robots.txt');
        $res->assertOk();
        $res->assertSee('Sitemap:', false);
        $res->assertSee('Disallow: /admin', false);
    }

    public function test_sitemap_xml_chua_trang(): void
    {
        $page = Page::create(['title' => ['vi' => 'Giới thiệu']]);

        $res = $this->get('/sitemap.xml');
        $res->assertOk();
        $res->assertHeader('Content-Type', 'application/xml');
        $res->assertSee('<urlset', false);
        $res->assertSee('/' . $page->slug, false);
    }

    public function test_redirect_301_hoat_dong(): void
    {
        Redirect::create([
            'from_path' => '/dich-vu-cu',
            'to_path' => '/services',
            'status_code' => 301,
            'is_active' => true,
        ]);

        $res = $this->get('/dich-vu-cu');
        $res->assertStatus(301);
        $res->assertRedirect(url('/services'));

        $this->assertSame(1, Redirect::first()->hits);
    }

    public function test_seo_service_gop_du_lieu_va_json_ld(): void
    {
        Setting::set('site_name', 'TEXO', 'general');
        Setting::set('seo_organization_name', 'Công ty TEXO', 'seo');

        $page = Page::create(['title' => ['vi' => 'Giới thiệu']]);
        $page->seo()->create([
            'meta_title' => ['vi' => 'Giới thiệu TEXO'],
            'meta_description' => ['vi' => 'Mô tả'],
            'robots_noindex' => false,
        ]);

        $seo = app(SeoService::class)->resolve($page->fresh('seo'), breadcrumbs: [
            ['name' => 'Trang chủ', 'url' => url('/')],
            ['name' => 'Giới thiệu', 'url' => url('/gioi-thieu')],
        ]);

        $this->assertSame('Giới thiệu TEXO', $seo['title']);
        $this->assertSame('index, follow', $seo['robots']);
        $this->assertSame('Giới thiệu TEXO', $seo['og']['title']);

        // JSON-LD phải có Organization + BreadcrumbList
        $types = collect($seo['json_ld'])->pluck('@type');
        $this->assertTrue($types->contains('Organization'));
        $this->assertTrue($types->contains('BreadcrumbList'));
        $this->assertSame('Công ty TEXO', collect($seo['json_ld'])->firstWhere('@type', 'Organization')['name']);
    }

    public function test_trang_settings_render(): void
    {
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $this->actingAs($admin)
            ->get(ManageSettings::getUrl())
            ->assertSuccessful();
    }
}
