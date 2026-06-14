@extends('layouts.app')
@section('title', 'Omnico Natural Resources, Inc.')

@section('content')

    <!-- HERO -->
    <section class="relative h-screen flex items-center justify-start overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-transparent z-10"></div>
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/BG.jpg') }}" class="w-full h-full object-cover" alt="Omnico background">
        </div>
        <div class="relative z-20 w-full max-w-7xl mx-auto px-6 md:px-8 text-white">
            <div class="max-w-xl text-left">
            <h1 class="fade-up text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold leading-tight mb-6 sm:mb-8 uppercase whitespace-normal break-words">
                <span class="whitespace-nowrap">Omnico Natural <BR> Resources, Inc.</span>
            </h1>
            <a href="{{ route('products.index') }}"
               class="fade-up inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-full transition transform hover:scale-105 mb-10">
                Explore Our Products
            </a>
            <p class="fade-up text-lg text-blue-100 italic mt-4 max-w-xl">
                "We are committed to make the Ilocos Norte's natural resources into LIFE"
            </p>
            </div>
        </div>
    </section>

   <!-- COMPANY OVERVIEW -->
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

        <!-- Image -->
        <div class="fade-up">
            <img src="{{ asset('images/omnico.JPG') }}"
                 alt="Company Overview"
                 class="w-full h-[500px] object-cover rounded-3xl shadow-xl">
        </div>

        <!-- Content -->
        <div class="fade-up">
            <p class="text-teal-600 font-semibold uppercase tracking-widest mb-3">
                Who We Are
            </p>

            <h2 class="text-5xl font-bold text-gray-800 mb-8 leading-tight">
                Company Overview
            </h2>

            <div class="text-gray-600 leading-relaxed text-lg space-y-6">
                <p>
                    Founded in 2005, our company has grown from a small local mining
                    operation into one of the region's most respected sand and gravel
                    exporters. With nearly two decades of experience, we have established
                    ourselves as a reliable supplier of premium quality aggregates to
                    construction companies, infrastructure developers, and industrial
                    clients across the globe.
                </p>

                <p>
                    Our headquarters is strategically located near major shipping routes,
                    allowing us to efficiently serve international markets. We operate
                    multiple processing plants equipped with state-of-the-art technology,
                    ensuring consistent product quality and timely delivery to our valued
                    customers.
                </p>

                <p>
                    Today, we employ over 500 dedicated professionals and have
                    successfully exported to more than 25 countries, building lasting
                    relationships with clients who trust us for their aggregate supply
                    needs.
                </p>
            </div>
        </div>

    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-20 text-center">
        <div class="fade-up">
            <p class="text-5xl font-extrabold text-teal-600">2005</p>
            <p class="text-gray-500 mt-2">Year Founded</p>
        </div>

        <div class="fade-up">
            <p class="text-5xl font-extrabold text-teal-600">500+</p>
            <p class="text-gray-500 mt-2">Employees</p>
        </div>

        <div class="fade-up">
            <p class="text-5xl font-extrabold text-teal-600">25+</p>
            <p class="text-gray-500 mt-2">Countries Served</p>
        </div>
    </div>
</section>


<!-- BUSINESS DESCRIPTION -->
<section class="bg-gray-50 py-24">
    <div class="max-w-7xl mx-auto px-6">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <!-- Content -->
            <div class="fade-up">

                <p class="text-teal-600 font-semibold uppercase tracking-widest mb-3">
                    What We Do
                </p>

                <h2 class="text-5xl font-bold text-gray-800 mb-8 leading-tight">
                    Business Description
                </h2>

                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    ONRI specializes in the extraction, processing, and global export of
                    high-quality sand and gravel. The company serves a diverse
                    international and domestic clientele, providing aggregates for
                    large-scale construction, infrastructure projects, and bulk material
                    importers.
                </p>

                <div class="space-y-6">

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-teal-100 flex items-center justify-center text-2xl">
                            ⭐
                        </div>
                        <div>
                            <h3 class="font-bold text-xl text-gray-800">
                                Premium Processing
                            </h3>
                            <p class="text-gray-600 mt-1">
                                State-of-the-art technology ensuring consistent quality
                                aggregates that meet international standards.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-teal-100 flex items-center justify-center text-2xl">
                            📦
                        </div>
                        <div>
                            <h3 class="font-bold text-xl text-gray-800">
                                Scalable Volume
                            </h3>
                            <p class="text-gray-600 mt-1">
                                Flexible production capacity capable of meeting the
                                requirements of large-scale projects worldwide.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-teal-100 flex items-center justify-center text-2xl">
                            🌍
                        </div>
                        <div>
                            <h3 class="font-bold text-xl text-gray-800">
                                Export Expertise
                            </h3>
                            <p class="text-gray-600 mt-1">
                                By prioritizing operational efficiency and regulatory
                                adherence, OMNICO provides a seamless supply chain for
                                the international construction industry.
                            </p>
                        </div>
                    </div>

                </div>

            </div>  

            <!-- Image -->
            <div class="fade-up">
                <img src="{{ asset('images/front.jpg') }}"
                     alt="Business Description"
                     class="w-full h-[500px] object-cover rounded-3xl shadow-xl">
            </div>

        </div>

    </div>
</section>

    <!-- EXPLORE LINKS (3 columns) -->
    <section class="max-w-7xl mx-auto px-6 py-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Products -->
           <div class="fade-up relative rounded-3xl overflow-hidden shadow-lg group h-80 bg-blue-900 flex flex-col justify-end">
    <img src="{{ asset('images/p5.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Products">
                <div class="relative z-20 p-8 text-white">
                    <p class="text-xs uppercase tracking-widest text-teal-400 font-semibold mb-1">OMNICO</p>
                    <h3 class="text-2xl font-bold mb-4">Products</h3>
                    <a href="{{ route('products.index') }}"
                       class="inline-block bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-6 py-2 rounded-full transition">
                        Explore →
                    </a>
                </div>
            </div>
            <!-- Services -->
            <div class="fade-up relative rounded-3xl overflow-hidden shadow-lg group h-80 bg-blue-900 flex flex-col justify-end">
    <img src="{{ asset('images/p1.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Services">
                <div class="relative z-20 p-8 text-white">
                    <p class="text-xs uppercase tracking-widest text-teal-400 font-semibold mb-1">OMNICO</p>
                    <h3 class="text-2xl font-bold mb-4">Services</h3>
                    <a href="{{ route('services.index') }}"
                       class="inline-block bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-6 py-2 rounded-full transition">
                        Explore →
                    </a>
                </div>
            </div>
            <div class="fade-up relative rounded-3xl overflow-hidden shadow-lg group h-80 bg-blue-900 flex flex-col justify-end">
    <img src="{{ asset('images/p2.jpg') }}" class="absolute inset-0 w-full h-full object-cover" alt="Gallery">
                <div class="relative z-20 p-8 text-white">
                    <p class="text-xs uppercase tracking-widest text-teal-400 font-semibold mb-1">OMNICO</p>
                    <h3 class="text-2xl font-bold mb-4">Gallery</h3>
                    <a href="{{ route('gallery.index') }}"
                       class="inline-block bg-teal-500 hover:bg-teal-600 text-white text-sm font-semibold px-6 py-2 rounded-full transition">
                        Explore →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-teal-600 py-24 text-center text-white fade-up">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-4xl font-bold mb-4">Ready to work with us?</h2>
            <p class="text-teal-100 mb-8 text-lg">Let's talk about how we can supply your project with the finest natural resources from Ilocos Norte.</p>
            <a href="{{ route('request.quote') }}"
               class="bg-white text-teal-700 font-bold px-10 py-3 rounded-full hover:bg-teal-50 transition transform hover:scale-105">
                Request a Quote
            </a>
        </div>
    </section>

@endsection