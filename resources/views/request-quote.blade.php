@extends('layouts.app')
@section('title', 'Request a Quote — Omnico')
@section('content')

    <!-- Hero -->
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">Get a Custom Proposal</p>
            <h1 class="text-5xl font-bold">Request a Quote</h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-24">
        <div class="max-w-3xl mx-auto">

            <div class="mb-8">
                <h2 class="text-4xl font-bold text-gray-800 mb-3">Request for a Quotation</h2>
                <p class="text-gray-400 text-sm">Fill out the short form and an Omnico Natural Resources, Inc. representative will contact you within one business day for further information.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                @if(session('success'))
                    <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <!-- Name Row -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">First Name <span class="text-red-500">*</span></label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}"
                                   placeholder="Juan"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Last Name <span class="text-red-500">*</span></label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}"
                                   placeholder="dela Cruz"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Middle Initial</label>
                            <input type="text" name="middle_initial" value="{{ old('middle_initial') }}"
                                   placeholder="A."
                                   maxlength="3"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm">
                        </div>
                    </div>

                    <!-- Email & Business -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Email Address <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="you@company.com"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Business Name <span class="text-red-500">*</span></label>
                            <input type="text" name="business_name" value="{{ old('business_name') }}"
                                   placeholder="Your company"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('business_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Contact & Country -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                            <input type="tel" name="contact_number" value="{{ old('contact_number') }}"
                                   placeholder="+63 9XX XXX XXXX"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('contact_number')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Country <span class="text-red-500">*</span></label>
                            <input type="text" name="country" value="{{ old('country') }}"
                                   placeholder="Philippines"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('country')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Region & City -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Region / State / Province <span class="text-red-500">*</span></label>
                            <input type="text" name="region" value="{{ old('region') }}"
                                   placeholder="Ilocos Norte"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('region')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">City <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                   placeholder="Laoag City"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Postal & Position -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Postal / Zip Code <span class="text-red-500">*</span></label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                                   placeholder="2900"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                   required>
                            @error('postal_code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Position</label>
                            <input type="text" name="position" value="{{ old('position') }}"
                                   placeholder="Procurement Manager"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm">
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-1 text-gray-700">Message <span class="text-red-500">*</span></label>
                        <textarea name="message" rows="5"
                                  placeholder="Tell us about your project and requirements..."
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-teal-500 text-sm"
                                  required>{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-teal-600 text-white font-semibold py-3 rounded-xl hover:bg-teal-700 transition">
                        Submit Quote Request
                    </button>
                </form>
            </div>

        </div>
    </section>

@endsection