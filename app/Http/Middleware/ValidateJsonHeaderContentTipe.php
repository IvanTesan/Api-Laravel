<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateJsonHeaderContentTipe
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->header("Accept")!=="application/vnd.api+json"){
            return response()->json([
                "status"=>406,
                "title"=>"Not Acceptable",
                "detail"=>"You must set Accept HTTP header with 'application/vnd.api+json'"
                
            ],406);
        }
        if (in_array($request->method(), ["POST", "PUT", "PATCH"]) &&
        $request->header("Content-Type")!=="application/vnd.api+json"){
            return response()->json([
                "status"=>415,
                "title"=>"Unsupported Media Type",
                "detail"=>"Data information is not supported"
                
            ],415);
        }
        return $next($request)
            ->header("Content-Type", "application/vnd.api+json");
    }
}
