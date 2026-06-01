<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Statistic;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('theme::home', [
            'statistics' => Statistic::active()->ordered()->get(),
            'services' => Service::active()->ordered()->take(6)->get(),
            'projects' => Project::active()->featured()->ordered()->take(6)->get(),
            'testimonials' => Testimonial::active()->ordered()->take(6)->get(),
            'certificates' => Certificate::active()->ordered()->take(8)->get(),
            'posts' => Post::latestPublished()->take(3)->get(),
            'seoOverrides' => [
                'title' => setting('seo_default_title') ?? setting('site_name') ?? config('seo.title'),
            ],
        ]);
    }
}
