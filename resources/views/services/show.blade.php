@extends('layouts.app')
@section('title', $service->title . ' — Omnico')

@section('content')
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">Our Services</p>
            <h1 class="text-5xl font-bold">{{ $service->title }}</h1>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-24 fade-up">
        <a href="{{ route('services.index') }}" class="text-teal-600 hover:underline text-sm">← Back to Services</a>
        <div class="mt-8">
            @if($service->icon)
                <div class="text-6xl mb-6">{{ $service->icon }}</div>
            @endif
            <p class="text-gray-600 leading-relaxed text-lg">
                {!! nl2br(e($service->description)) !!}
            </p>
        </div>
    </section>
@endsection