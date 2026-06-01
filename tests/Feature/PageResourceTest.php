<?php

namespace Tests\Feature;

use App\Filament\Resources\Certificates\CertificateResource;
use App\Filament\Resources\Contacts\ContactResource;
use App\Filament\Resources\Menus\MenuResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\PostCategories\PostCategoryResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\Statistics\StatisticResource;
use App\Filament\Resources\Tags\TagResource;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PageResourceTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Super admin: Gate::before của Shield cấp toàn quyền
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('super_admin');
    }

    /**
     * Render trang list & create của mọi resource => dựng toàn bộ form/table
     * schema phía server (bắt lỗi component, quan hệ SEO, locale switcher...).
     */
    public function test_tat_ca_resource_render_khong_loi(): void
    {
        $resources = [
            PageResource::class, ServiceResource::class, ProjectResource::class,
            PostResource::class, PostCategoryResource::class, TagResource::class,
            CertificateResource::class, TestimonialResource::class,
            StatisticResource::class, MenuResource::class, ContactResource::class,
        ];

        foreach ($resources as $resource) {
            $this->actingAs($this->admin)
                ->get($resource::getUrl('index'))
                ->assertSuccessful();

            // Contact không có trang create
            if (array_key_exists('create', $resource::getPages())) {
                $this->actingAs($this->admin)
                    ->get($resource::getUrl('create'))
                    ->assertSuccessful();
            }
        }
    }

    /** Trang edit dựng form + nạp dữ liệu (gồm section SEO qua relationship) */
    public function test_trang_edit_render_voi_seo(): void
    {
        $page = Page::create([
            'title' => ['vi' => 'Giới thiệu', 'en' => 'About'],
            'content' => ['vi' => 'Nội dung', 'en' => 'Content'],
        ]);
        $page->seo()->create(['meta_title' => ['vi' => 'SEO VI', 'en' => 'SEO EN']]);

        $this->actingAs($this->admin)
            ->get(PageResource::getUrl('edit', ['record' => $page]))
            ->assertSuccessful();
    }

    /** Tầng dữ liệu: dịch VI/EN + SEO polymorphic lưu đúng */
    public function test_du_lieu_song_ngu_va_seo(): void
    {
        $page = Page::create([
            'title' => ['vi' => 'Trang VI', 'en' => 'Page EN'],
        ]);
        $page->seo()->create([
            'meta_title' => ['vi' => 'Tiêu đề SEO', 'en' => 'SEO Title'],
            'robots_noindex' => true,
        ]);

        $this->assertSame('trang-vi', $page->slug); // slug tự sinh
        $this->assertSame('Trang VI', $page->getTranslation('title', 'vi'));
        $this->assertSame('Page EN', $page->getTranslation('title', 'en'));
        $this->assertSame('SEO Title', $page->seo->getTranslation('meta_title', 'en'));
        $this->assertTrue($page->seo->robots_noindex);
        $this->assertSame('noindex, follow', $page->seo->robotsContent());
    }
}
