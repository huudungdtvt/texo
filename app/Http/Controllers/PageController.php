<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    /**
     * Hiển thị trang nội dung động (CMS) theo slug.
     * Là route bắt cuối cùng nên không đè các route cố định.
     */
    public function show(string $slug): View
    {
        $page = Page::active()->where('slug', $slug)->firstOrFail();

        return view('theme::page', [
            'page' => $page,
            'seoModel' => $page,
            'seoOverrides' => ['fallback_title' => $page->title],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => $page->title, 'url' => url('/' . $page->slug)],
            ],
        ]);
    }
}
