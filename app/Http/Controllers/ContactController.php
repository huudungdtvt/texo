<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('theme::contact', [
            'seoOverrides' => ['fallback_title' => 'Liên hệ'],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => 'Liên hệ', 'url' => url('/contact')],
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Validate & sanitize input
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [], [
            'name' => 'họ tên',
            'email' => 'email',
            'message' => 'nội dung',
        ]);

        Contact::create([
            ...$data,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        return redirect()->back()
            ->with('contact_success', 'Cảm ơn bạn! Chúng tôi đã nhận được thông tin và sẽ liên hệ sớm.');
    }
}
