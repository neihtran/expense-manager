<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class IsAdmin {
    public function handle(Request $request, Closure $next) {
        if(!auth()->check()) {
            return redirect()->route('login');
        }
        if(auth()->user()->role !== 'admin'){
            abort(403, 'Chỉ admin được phép truy cập');
        }
        return $next($request);
    }
}
