<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function show(string $slug)
    {
        $product = (object) [
            'title'            => 'Product Details',
            'short_description' => 'Static placeholder product content for the public site.',
            'description'      => 'This product page is currently rendered without database access.',
        ];

        return view('products.show', compact('product'));
    }
}