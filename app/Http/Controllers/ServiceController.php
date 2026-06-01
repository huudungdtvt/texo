<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('theme::services.index', [
            'services' => Service::active()->ordered()->get(),
            'seoOverrides' => ['fallback_title' => 'Dịch vụ'],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => 'Dịch vụ', 'url' => url('/services')],
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $service = Service::active()->where('slug', $slug)->firstOrFail();

        return view('theme::services.show', [
            'service' => $service,
            'others' => Service::active()->ordered()->whereKeyNot($service->getKey())->take(5)->get(),
            'seoModel' => $service,
            'seoOverrides' => ['fallback_title' => $service->title],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => 'Dịch vụ', 'url' => url('/services')],
                ['name' => $service->title, 'url' => url('/services/' . $service->slug)],
            ],
        ]);
    }
}
