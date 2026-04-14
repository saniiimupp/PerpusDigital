<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
   public function handle(Request $request, Closure $next, ...$roles)
{
    $user = Auth::user();

    // ✅ 1. wajib login
    if (!$user) {
        return redirect('/login');
    }

    // ✅ 2. pastikan role ada
    if (!$user->role) {
        abort(403, 'Role belum diset');
    }

    // ✅ 3. cek role
    if (!in_array($user->role, $roles)) {
        abort(403, 'Tidak punya akses');
    }

    return $next($request);
}
}