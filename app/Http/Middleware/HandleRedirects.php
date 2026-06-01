<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Kiểm tra bảng redirects và chuyển hướng 301/302 nếu đường dẫn hiện tại khớp.
 * Chạy global (trước router) để bắt cả URL cũ không còn route.
 */
class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        // Bỏ qua khu vực admin để không ảnh hưởng panel
        if ($request->is('admin', 'admin/*')) {
            return $next($request);
        }

        try {
            $path = '/' . ltrim($request->path(), '/');

            $redirect = Redirect::query()
                ->where('is_active', true)
                ->where(function ($q) use ($path, $request) {
                    $q->where('from_path', $path)
                        ->orWhere('from_path', $request->path());
                })
                ->first();
        } catch (Throwable $e) {
            // DB chưa sẵn sàng (vd trước khi migrate) -> bỏ qua, không làm sập site
            return $next($request);
        }

        if ($redirect) {
            // Đếm lượt dùng (không chặn response)
            $redirect->incrementQuietly('hits');

            $target = $redirect->to_path;
            if (! str_starts_with($target, 'http')) {
                $target = url($target);
            }

            return redirect()->away($target, $redirect->status_code);
        }

        return $next($request);
    }
}
