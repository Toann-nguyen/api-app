<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * kiem tra user co quyen auth()->check()
     * tao $user = auth()->user() de check xem no co la admin khong
     * kiem tra xem pression neu khong co thi thong bao user la khong co
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ... $permissions): Response
    {
        if(!auth()->check()){
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',

            ], 401);
        }

        $user = auth()->user();

        if($user->isAdmin()){
            return $next($request);
        }

        foreach($permissions as $permission){
            if($user->hasPermission($permission)){
                return response()->json([
                    'sucess' => true,
                    'message' => 'Insufficient permissions'
                ], 403);
            }
        }
        return $next($request);
    }
}