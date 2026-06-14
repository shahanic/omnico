<?php

namespace App\Http\Controllers;

class ServiceController extends Controller
{
    public function index()
    {
        return view('services.index');
    }

    public function show(string $slug)
    {
        $service = (object) [
            'title'       => 'Service Details',
            'icon'        => '⚓',
            'description' => 'This page is currently rendered statically for the public site.',
        ];

        return view('services.show', compact('service'));
    }
}