<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GatewayController extends Controller
{
    public function handle(Request $request , $any)
    {
        $services = $this->resolveService($any);
        
        if(!$services) {
            return response()->json(['error' => 'path not found'] , 404);
        }

        $service = $services->where('path_route' , $any)->first();
        $host = $service->host_service;
        $pathService = $service->path_service;
        $pathRoute = $service->path_route;
        
        $url = $host . '/' . $pathService . '/' . $pathRoute;

        $response = Http::withHeaders([
            'X-For-Gateway' => 'true',
        ])->send($request->method() , $url , [
            'query' => $request->query(),
            'json' => $request->all(),
        ]);

        return response($response->body() , $response->status())->withHeaders($response->headers());
    }

    private function resolveService($path)
    {      
        $services = null;

        if(str_starts_with($path , 'user')) {
            $services = Service::where('name' , 'user')->get();
        }
        elseif(str_starts_with($path , 'wallet')) {
            $services = Service::where('name' , 'wallet')->get();
        }
        else {
            $services = Service::where('name' , 'admin')->get();
        }

        return $services;
    }
}
