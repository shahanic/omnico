@extends('layouts.app')
@section('title', $product->title . ' — Omnico')

@section('content')
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">Product Details</p>
            <h1 class="text-5xl font-bold">{{ $product->title }}</h1>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-24">
        <div class="fade-up bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="h-56 bg-gradient-to-br from-blue-900 via-blue-800 to-teal-600 flex items-center justify-center text-6xl text-white">📦</div>
            <div class="p-8 md:p-10">
                <span class="bg-teal-100 text-teal-700 text-xs font-semibold px-3 py-1 rounded-full">Product</span>
                <h1 class="text-4xl font-bold text-gray-900 mt-4 mb-3">{{ $product->title }}</h1>
                <p class="text-gray-500 text-lg leading-relaxed mb-6">{{ $product->short_description }}</p>
                <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $product->description ?? 'No additional description available yet.' }}
                </div>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('request.quote') }}"
                       class="bg-blue-700 text-white px-8 py-3 rounded-full font-semibold hover:bg-blue-800 transition">
                        Request a Quote
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="border border-gray-300 text-gray-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-50 transition">
                        ← All Products
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection