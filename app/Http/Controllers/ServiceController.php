<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth:api');
    // }

    public function showAll()
    {
        $services = Service::all();
        
        return ServiceResource::collection($services);
    }

    public function showOne(Service $service)
    {
        return ServiceResource::make($service);
    }
    
    public function create(CreateServiceRequest $request)
    {
        $validated = $request->validated();

        $service = Service::create($validated);

        return ServiceResource::make($service);
    }

    public function delete(Service $service)
    {
        $service->delete();

        return response()->json(['message' => 'Route got deleted']);
    }
}
