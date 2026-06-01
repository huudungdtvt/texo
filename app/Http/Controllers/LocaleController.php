<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /**
     * Đổi ngôn ngữ frontend (lưu vào session) rồi quay lại trang trước.
     */
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (array_key_exists($locale, locales())) {
            $request->session()->put('locale', $locale);
        }

        return redirect()->back();
    }
}
