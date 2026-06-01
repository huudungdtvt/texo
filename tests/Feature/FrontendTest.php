<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::set('site_name', 'TEXO', 'general');
    }

    public function test_trang_chu_render(): void
    {
        $res = $this->get('/');
        $res->assertOk();
        $res->assertSee('TEXO', false);
    }

    public function test_cac_trang_danh_sach_render(): void
    {
        $this->get('/services')->assertOk();
        $this->get('/projects')->assertOk();
        $this->get('/news')->assertOk();
        $this->get('/contact')->assertOk();
    }

    public function test_trang_chi_tiet_render(): void
    {
        $service = Service::create(['title' => ['vi' => 'Quản lý dự án'], 'content' => ['vi' => 'ND']]);
        $project = Project::create(['name' => ['vi' => 'Wyndham Soleil'], 'content' => ['vi' => 'ND']]);
        $post = Post::create(['title' => ['vi' => 'Tin mới'], 'content' => ['vi' => 'ND'], 'is_active' => true, 'published_at' => now()->subDay()]);
        $page = Page::create(['title' => ['vi' => 'Giới thiệu'], 'content' => ['vi' => 'ND']]);

        $this->get('/services/' . $service->slug)->assertOk()->assertSee('Quản lý dự án', false);
        $this->get('/projects/' . $project->slug)->assertOk()->assertSee('Wyndham Soleil', false);
        $this->get('/news/' . $post->slug)->assertOk()->assertSee('Tin mới', false);
        $this->get('/' . $page->slug)->assertOk()->assertSee('Giới thiệu', false);
    }

    public function test_gui_form_lien_he(): void
    {
        $res = $this->post('/contact', [
            'name' => 'Nguyễn Văn A',
            'email' => 'a@example.com',
            'message' => 'Tôi cần tư vấn dự án.',
        ]);

        $res->assertRedirect();
        $this->assertDatabaseHas('contacts', [
            'email' => 'a@example.com',
            'status' => 'new',
        ]);
    }

    public function test_form_lien_he_validate(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'sai', 'message' => ''])
            ->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_doi_ngon_ngu(): void
    {
        $this->get('/locale/en')->assertRedirect();
        $this->assertSame('en', session('locale'));
    }
}
