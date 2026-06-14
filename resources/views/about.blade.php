@extends('layouts.app')
@section('title', 'About Us — Omnico')

@section('content')

    <!-- Hero -->
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">Our Story</p>
            <h1 class="text-5xl font-bold">About Our Company</h1>
        </div>
    </section>

    <!-- Company Overview -->
    <section class="max-w-6xl mx-auto px-6 py-24">
        <div class="text-center mb-16 fade-up">
            <p class="text-teal-600 font-semibold uppercase tracking-widest mb-2">Overview</p>
            <h2 class="text-4xl font-bold">OMNICO NATURAL RESOURCES, INC.</h2>
        </div>
        <p class="text-gray-600 leading-relaxed text-lg text-center max-w-4xl mx-auto mb-20 fade-up">
            OMNICO NATURAL RESOURCES, INC. is a Philippine-based natural resources/mining company primarily engaged in the extraction, processing, and export of high-quality sand and gravel for international construction and infrastructure projects. The company caters to local and overseas clients requiring consistent volume, export-grade quality, and reliable shipping coordination.
            OMNICO operates with a strong focus on compliance with Philippine mining, export, and environmental regulations, ensuring that all materials meet international standards and client specifications.
        </p>

        <!-- Mission / Vision -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 fade-up">
            <div class="bg-blue-900 text-white rounded-2xl p-10">
                <div class="text-4xl mb-4">🎯</div>
                <h3 class="text-2xl font-bold mb-4">Mission</h3>
                <ul class="text-blue-100 leading-relaxed space-y-3 text-sm">
                    <li>We aim to be the company most known for bringing into global arena the Philippine Sand Products with high-end quality to the satisfaction of our clients.</li>
                    <li>We shall always be a player with integrity in our commitments and with priority in environmental safety and security.</li>
                    <li>We are partner in changing the socio-economic standing of our employees and stakeholders of our business operations.</li>
                </ul>
            </div>
            <div class="bg-teal-600 text-white rounded-2xl p-10">
                <div class="text-4xl mb-4">🌟</div>
                <h3 class="text-2xl font-bold mb-4">Vision</h3>
                <p class="text-teal-100 leading-relaxed text-sm">
                    To become the dominant and leading supplier of excellent quality sand and aggregate products to clients engaged in construction business in all potential foreign countries.
                </p>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="bg-gray-50 py-24">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-16 fade-up">
                <p class="text-teal-600 font-semibold uppercase tracking-widest mb-2">What Drives Us</p>
                <h2 class="text-4xl font-bold">Our Core Values</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @php
                    $values = [
                        ['icon' => '🤝', 'title' => 'Integrity',        'desc' => 'We conduct business with honesty, transparency, and ethical practices in all our dealings.'],
                        ['icon' => '🌱', 'title' => 'Sustainability',    'desc' => 'Committed to environmentally responsible mining practices that preserve natural resources.'],
                        ['icon' => '⭐', 'title' => 'Excellence',        'desc' => 'Striving for the highest quality standards in every product and service we deliver.'],
                        ['icon' => '👥', 'title' => 'Teamwork',          'desc' => 'Fostering collaboration and mutual respect among our employees and partners.'],
                        ['icon' => '💡', 'title' => 'Innovation',        'desc' => 'Continuously improving our processes through technology and creative solutions.'],
                        ['icon' => '🎯', 'title' => 'Customer Focus',    'desc' => 'Prioritizing client satisfaction and building long-term partnerships based on trust.'],
                    ];
                @endphp
                @foreach($values as $value)
                    <div class="fade-up bg-white rounded-2xl p-8 shadow hover:shadow-lg transition text-center group">
                        <div class="text-4xl mb-4">{{ $value['icon'] }}</div>
                        <h3 class="text-lg font-bold mb-2 group-hover:text-teal-600 transition">{{ $value['title'] }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">{{ $value['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection     