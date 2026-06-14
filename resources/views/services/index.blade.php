@extends('layouts.app')
@section('title', 'Services — Omnico')
@section('content')
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">What We Offer</p>
            <h1 class="text-5xl font-bold">Our Services</h1>
        </div>
    </section>
    <section class="max-w-6xl mx-auto px-6 py-24 space-y-16">
        <div class="fade-up grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="rounded-2xl h-64 overflow-hidden">
                <img src="{{ asset('images/port/2.png') }}" alt="Tugboat Operations"
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null; this.src='{{ asset('images/port/2.png') }}'">
            </div>
            <div>
                <!-- <p class="text-teal-600 font-semibold uppercase tracking-widest text-sm mb-2">Maritime</p> -->
                <h2 class="text-3xl font-bold mb-4">Tugboat Operations</h2>
                <p class="text-gray-600 leading-relaxed">Our fleet of modern tugboats ensures safe and efficient transportation of materials from processing plants to loading points. We provide reliable maritime logistics with experienced crews and well-maintained vessels.</p>
            </div>
        </div>
        <div class="fade-up grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="order-2 md:order-1">
                <!-- <p class="text-teal-600 font-semibold uppercase tracking-widest text-sm mb-2">Operations</p> -->
                <h2 class="text-3xl font-bold mb-4">Loading Operations</h2>
                <p class="text-gray-600 leading-relaxed">State-of-the-art loading equipment and systems enable rapid, efficient material handling. Our experienced team ensures precise loading operations with minimal waste and maximum safety standards.</p>
            </div>
            <div class="order-1 md:order-2 rounded-2xl h-64 overflow-hidden">
                <img src="{{ asset('images/p1.png') }}" alt="Loading Operations"
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null; this.src='{{ asset('images/port/6.jpg') }}'">
            </div>
        </div>
        <div class="fade-up grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="rounded-2xl h-64 overflow-hidden">
                <img src="{{ asset('images/p3.jpg.jpg') }}" alt="Supply Chain Management"
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null; this.src='{{ asset('images/p3.jpg') }}'">
            </div>
            <div>
                <!-- <p class="text-teal-600 font-semibold uppercase tracking-widest text-sm mb-2">Logistics</p> -->
                <h2 class="text-3xl font-bold mb-4">Logistics Coordination</h2>
                <p class="text-gray-600 leading-relaxed">Comprehensive logistics management from extraction to delivery. We coordinate all aspects of the supply chain to ensure timely delivery and seamless operations for our global clients.</p>
            </div>
        </div>
    </section>
    <section class="bg-teal-600 py-20 text-white text-center fade-up">
        <h2 class="text-3xl font-bold mb-4">Need our services?</h2>
        <p class="text-teal-100 mb-8">Contact us today and let us discuss how we can support your project.</p>
        <a href="{{ route('contact') }}" class="bg-white text-teal-700 font-bold px-10 py-3 rounded-full hover:bg-teal-50 transition">
            Get In Touch
        </a>
    </section>
@endsection