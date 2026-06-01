<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('theme::news.index', [
            'posts' => Post::latestPublished()->with('category')->paginate(9),
            'categories' => PostCategory::active()->get(),
            'seoOverrides' => ['fallback_title' => 'Tin tức'],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => 'Tin tức', 'url' => url('/news')],
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $post->incrementQuietly('views');

        return view('theme::news.show', [
            'post' => $post,
            'related' => Post::latestPublished()->whereKeyNot($post->getKey())->take(3)->get(),
            'seoModel' => $post,
            'seoOverrides' => ['fallback_title' => $post->title],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => 'Tin tức', 'url' => url('/news')],
                ['name' => $post->title, 'url' => url('/news/' . $post->slug)],
            ],
        ]);
    }
}
