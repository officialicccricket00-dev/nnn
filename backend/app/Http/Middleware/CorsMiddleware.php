<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CorsMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $allowed = array_filter([
            config('app.frontend_url'),
            'http://localhost:5173',
            'http://localhost:3000',
            'http://127.0.0.1:5173',
        ]);
        $origin = $request->header('Origin','');
        $allowOrigin = in_array($origin,$allowed) || str_ends_with($origin,'.netlify.app') || str_ends_with($origin,'.railway.app') ? $origin : ($allowed[0] ?? '*');

        if ($request->isMethod('OPTIONS')) {
            return response('',200)
                ->header('Access-Control-Allow-Origin',$allowOrigin)
                ->header('Access-Control-Allow-Methods','GET,POST,PUT,PATCH,DELETE,OPTIONS')
                ->header('Access-Control-Allow-Headers','Content-Type,Authorization,Accept')
                ->header('Access-Control-Allow-Credentials','true')
                ->header('Access-Control-Max-Age','86400');
        }
        $response = $next($request);
        return $response
            ->header('Access-Control-Allow-Origin',$allowOrigin)
            ->header('Access-Control-Allow-Methods','GET,POST,PUT,PATCH,DELETE,OPTIONS')
            ->header('Access-Control-Allow-Headers','Content-Type,Authorization,Accept')
            ->header('Access-Control-Allow-Credentials','true');
    }
}
