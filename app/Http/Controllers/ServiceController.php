<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('modules.services.services', compact('services'));
    }


    public function show(Service $service) 
    {
        return response()->json([
            'service' => $service
        ]);
    }


    public function list()
    {
        $service = Service::all();

        dd($service);

        return response()->json([
            'service' => $service
        ]);
    }
}
