@extends('layouts.app')
@section('title', 'Contact Us — Omnico')

@section('content')

    <!-- Hero -->
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">Get In Touch</p>
            <h1 class="text-5xl font-bold">Contact Us</h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-24 space-y-20">

        <!-- FOR PLANT INQUIRIES -->
        <div class="fade-up">
            <p class="text-teal-600 font-bold uppercase tracking-widest text-sm mb-6">For Plant Inquiries</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

                <!-- Contact Details -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 space-y-5">
                    <div class="flex items-start gap-4">
                        <span class="text-2xl mt-0.5">📍</span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Address</p>
                            <p class="text-gray-700 font-medium">Brgy 20A Gabut Norte, Badoc, Ilocos Norte</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-2xl mt-0.5">📞</span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Phone</p>
                            <p class="text-gray-700 font-medium">09** *** ****</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-2xl mt-0.5">✉️</span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Email</p>
                            <a href="mailto:***************@gmail.com"
                               class="text-teal-600 font-medium hover:underline">
                                ***************@gmail.com
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Google Map — Badoc, Ilocos Norte -->
                <div class="rounded-2xl overflow-hidden shadow-lg h-64 md:h-full min-h-[260px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3795.058480653116!2d120.4778454!3d17.976015999999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x338e9569810fd62b%3A0x85f179e620036989!2sOmnico%20Natural%20Resources%2C%20Inc.!5e0!3m2!1sen!2sph!4v1781085728125!5m2!1sen!2sph"
                        width="100%"
                        height="100%"
                        style="border:0; min-height: 260px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Sand Processing & Crushing Plant Info -->
            <div class="mt-8 bg-teal-50 border border-teal-100 rounded-2xl p-8">
                <h3 class="text-base font-bold text-teal-800 uppercase tracking-widest mb-1">Sand Processing & Crushing Plant</h3>
                <p class="text-teal-700 text-sm mb-4">Fully operational sand processing and crushing plant</p>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 w-2 h-2 rounded-full bg-teal-500 flex-shrink-0"></span>
                        <span class="text-teal-900 text-sm">Licensed quarry areas within approved extraction zones in the Philippines</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 w-2 h-2 rounded-full bg-teal-500 flex-shrink-0"></span>
                        <span class="text-teal-900 text-sm">With stockpile capacity of <strong>20,000 MT</strong> of processed sand</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- FOR PORT INQUIRIES -->
        <div class="fade-up">
            <p class="text-teal-600 font-bold uppercase tracking-widest text-sm mb-6">For Port Inquiries</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

                <!-- Contact Details -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 space-y-5">
                    <div class="flex items-start gap-4">
                        <span class="text-2xl mt-0.5">📍</span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Address</p>
                            <p class="text-gray-700 font-medium">Brgy 18 San Isidro, Sarrat, Ilocos Norte</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-2xl mt-0.5">📞</span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Phone</p>
                            <p class="text-gray-700 font-medium">09** *** ****</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <span class="text-2xl mt-0.5">✉️</span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Email</p>
                            <a href="mailto:onrimktgdept@gmail.com"
                               class="text-teal-600 font-medium hover:underline">
                                onrimktgdept@gmail.com
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Google Map — Sarrat, Ilocos Norte -->
                <div class="rounded-2xl overflow-hidden shadow-lg h-64 md:h-full min-h-[260px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3791.9401018253834!2d120.6461704754289!3d18.120557081270363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x338ec50001a8e6ef%3A0x2a1af90aff0f49cf!2sOmnico%20Sarrat%20Plant!5e0!3m2!1sen!2sph!4v1781085889626!5m2!1sen!2sph"
                        width="100%"
                        height="100%"
                        style="border:0; min-height: 260px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Private Port Info -->
            <div class="mt-8 bg-blue-50 border border-blue-100 rounded-2xl p-8">
                <h3 class="text-base font-bold text-blue-800 uppercase tracking-widest mb-1">Private Non-Commercial International Port</h3>
                <p class="text-blue-700 text-sm mb-4">Accredited and export-capable port suitable for bulk loading shipment</p>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></span>
                        <span class="text-blue-900 text-sm">Loading capacity of <strong>2,000 MT/hour</strong> and consists of 44 hoppers</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></span>
                        <span class="text-blue-900 text-sm">204 meters in length, 71.6 meters in width, 12 meters in depth, and 50 tons in bollard capacity</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="fade-up max-w-3xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-teal-600 font-semibold uppercase tracking-widest mb-2">Send a Message</p>
                <h2 class="text-3xl font-bold text-gray-800">Request a Quote</h2>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                @if(session('success'))
                    <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   placeholder="Your name"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="your@email.com"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1 text-gray-700">Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}"
                               placeholder="How can we help?"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-1 text-gray-700">Message</label>
                        <textarea name="message" rows="5"
                                  placeholder="Tell us about your project and requirements..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                  required>{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit"
                            class="w-full bg-teal-600 text-white font-semibold py-3 rounded-xl hover:bg-teal-700 transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>

    </section>

@endsection