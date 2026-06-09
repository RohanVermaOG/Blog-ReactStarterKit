<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    // public function handle(Request $request, Closure $next, string $role): Response
    // {
    //  if(!$request ->user() || !$request->user()->role !== $role){
    //            if($request->user() && $request->user()->role !== 'admin'){
    //                 return redirect()->route('admin.posts.index');
    //             }
    //             return redirect()->route('user.posts.index');
    // }
    // return $next($request);
    // }
    public function handle(Request $request, Closure $next, string $role)
{
    // 1. Check if the user is logged in and has the required role
    if ($request->user() && $request->user()->role === $role) {
        return $next($request);
    }

    // If they are not the right role, redirect them, BUT check current route first
    $currentRoute = $request->route()->getName();

    if ($request->user() && $request->user()->role === 'admin' && $currentRoute !== 'admin.posts.index') {
        return redirect()->route('admin.posts.index');
    }

    if ($currentRoute !== 'user.posts.index') {
        return redirect()->route('user.posts.index');
    }

    // If they are already on the index page and still unauthorized, 
    // abort with an error instead of redirecting again
    abort(403, 'Unauthorized access.');
}
}
