<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthSatum
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // // Kiểm tra auth trước
        // if (!auth()->check()) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Unauthenticated AuthSatum'
        //     ], 401);
        // }
        // dd(auth()->check(), auth()->user(), $request);
        // // Kiểm tra role 'satum'
        // if (auth()->user()->role !== 'admin') {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Bạn không có quyền truy cập.'
        //     ], 403);
        // }

        // return $next($request);
         $user = $request->user(); // Sanctum gắn user ở đây

    if (!$user) {
        return response()->json(['message' => 'Unauthenticated in AuthSatum.php'], 401);
    }

    if ($user->role !== 'admin') {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    return $next($request);

    }
}