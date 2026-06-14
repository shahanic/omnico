@extends('layouts.app')
@section('title', 'Products — Omnico')

@section('content')

    <!-- Hero -->
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">Our Offerings</p>
            <h1 class="text-5xl font-bold">Products</h1>
            <p class="mt-4 text-blue-100 max-w-2xl mx-auto">Premium sand, gravel, and mineral products sourced and processed for domestic and export markets.</p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-24">
        @php
        $products = [
            [
                'id'          => 1,
                'icon'        => '🪨',
                'title'       => '5-20 MM Gravel',
                'short'       => 'Commonly used for concrete mixing and road base applications.',
                'description' => "A widely used aggregate in the construction industry. The 5-20mm grading makes it ideal for concrete mixing, road base layers, and drainage systems.\n\nConsistent particle size ensures reliable structural performance across large-scale projects.",
                'specs'       => ['Size: 5mm – 20mm', 'Use: Concrete / Road Base', 'Packaging: Bulk' ],
                'image'       => 'images/rock/520.jpg',
                'images'      => ['images/rock/520.jpg', 'images/rock/carousel/520 gr.png'],
            ],
            [
                'id'          => 2,
                'icon'        => '🪨',
                'title'       => 'Gravel 1"',
                'short'       => 'Suitable for heavy-duty construction and load-bearing structures.',
                'description' => "One-inch gravel is a standard aggregate used in heavy-duty construction. Its size and strength make it ideal for load-bearing concrete structures, retaining walls, and large foundations.\n\nHigh compressive strength suitable for infrastructure and industrial applications.",
                'specs'       => ['Size: 25mm (1 inch)', 'Use: Heavy-Duty Structures', 'Packaging: Bulk', 'Min. Order: 500 MT'],
                'image'       => 'images/rock/gravel 1.jpg',
                'images'      => ['images/rock/gravel 1.jpg', 'images/rock/carousel/1 gr.png'],
            ],
            [
                'id'          => 3,
                'icon'        => '💎',
                'title'       => 'Gravita',
                'short'       => 'Specially graded aggregate for specific engineering and construction requirements.',
                'description' => "Gravita is a specially processed and graded aggregate designed to meet precise engineering specifications. Used in high-performance concrete mixes and specialty construction projects.\n\nIdeal for clients with strict aggregate grading requirements.",
                'specs'       => ['Type: Specialty Graded', 'Use: Engineering / Construction', 'Packaging: Bulk', 'Min. Order: 300 MT'],
                'image'       => 'images/rock/gravita.jpg',
                'images'      => ['images/rock/gravita.jpg', 'images/rock/carousel/gravita.png'],
            ],
            [
                'id'          => 4,
                'icon'        => '🏖️',
                'title'       => 'Masonry Sand',
                'short'       => 'Fine-textured sand suitable for plastering, masonry, and finishing works.',
                'description' => "A fine, clean sand used primarily in masonry, plastering, and surface finishing applications. Its consistent texture ensures smooth application and strong bonding in mortar mixes.\n\nWidely used by contractors for both interior and exterior finishing works.",
                'specs'       => ['Grain: Fine Texture', 'Use: Plastering / Masonry', 'Packaging: Bulk', 'Min. Order: 200 MT'],
                'image'       => 'images/rock/masonry.jpg',
                'images'      => ['images/rock/masonry.jpg', 'images/rock/carousel/masonry.png'],
            ],
            [
                'id'          => 5,
                'icon'        => '🏗️',
                'title'       => 'Construction Sand',
                'short'       => 'Ideal for structural concrete works, foundations, and major construction projects.',
                'description' => "Premium construction sand carefully screened and washed for use in structural concrete, foundation works, and major infrastructure projects.\n\nMeets international standards for construction aggregate, trusted by contractors across Southeast Asia.",
                'specs'       => ['Grain: Medium', 'Use: Structural Concrete', 'Packaging: Bulk', 'Min. Order: 500 MT'],
                'image'       => 'images/rock/construction.jpg',
                'images'      => ['images/rock/construction.jpg', 'images/rock/carousel/cons.png'],
            ],
            [
                'id'          => 6,
                'icon'        => '🌊',
                'title'       => 'Reclamation Sand',
                'short'       => 'Ideal to be pumped or dumped into a designated water area to raise ground level above sea level.',
                'description' => "Reclamation sand is specifically sourced for land reclamation projects. It can be pumped hydraulically or dumped mechanically to raise ground levels in coastal and offshore areas.\n\nUsed extensively in island development, port expansion, and coastal infrastructure projects.",
                'specs'       => ['Type: Reclamation Grade', 'Use: Land Reclamation', 'Packaging: Bulk Vessel', 'Min. Order: 10,000 MT'],
                'image'       => 'images/rock/reclamation.jpg',
                'images'      => ['images/rock/reclamation.jpg'],
            ],
            [
                'id'          => 7,
                'icon'        => '🚧',
                'title'       => '¾ Gravel',
                'short'       => 'Versatile aggregate for concrete production and drainage systems.',
                'description' => "Three-quarter inch gravel is one of the most versatile aggregates in construction. Widely used in concrete production, pipe bedding, and drainage system installations.\n\nIts balanced size provides excellent drainage properties while maintaining structural integrity.",
                'specs'       => ['Size: 19mm (¾ inch)', 'Use: Concrete / Drainage', 'Packaging: Bulk', 'Min. Order: 500 MT'],
                'image'       => 'images/rock/34 gravel.jpg',
                'images'      => ['images/rock/34 gravel.jpg', 'images/rock/carousel/34 gr.png'],
            ],
            [
                'id'          => 8,
                'icon'        => '⚗️',
                'title'       => 'Mixed Sand and Gravel',
                'short'       => 'Ready-to-use mix ideal for cost-efficient construction and backfilling works.',
                'description' => "A pre-blended mix of sand and gravel providing a cost-effective solution for backfilling, site preparation, and general construction use.\n\nReady-to-use straight from delivery, reducing on-site mixing time and labor costs.",
                'specs'       => ['Type: Blended Mix', 'Use: Backfill / General', 'Packaging: Bulk', 'Min. Order: 500 MT'],
                'image'       => 'images/rock/mixed sg.jpg',
                'images'      => ['images/rock/mixed sg.jpg', 'images/rock/carousel/mixed sng.png'],
            ],
            [
                'id'          => 9,
                'icon'        => '⛏️',
                'title'       => 'Mixed Gravel',
                'short'       => 'A combination of various gravel sizes for general construction use.',
                'description' => "Mixed gravel combines multiple gravel grades into one product, making it ideal for general construction, base layer preparation, and fill applications where precise grading is not required.\n\nA practical and economical choice for bulk construction projects.",
                'specs'       => ['Type: Multi-Grade Mix', 'Use: General Construction', 'Packaging: Bulk', 'Min. Order: 500 MT'],
                'image'       => 'images/rock/mixed g.jpg',
                'images'      => ['images/rock/mixed g.jpg', 'images/rock/carousel/mixed g.png'],
            ],
        ];
        @endphp

        <!-- 3x3 Grid — full image cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($products as $product)
                <article class="fade-up group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition cursor-pointer h-72"
                         onclick="openProduct({{ $product['id'] }})">

                    <!-- Full background image -->
                    <div class="absolute inset-0">
                        <img src="{{ asset($product['image']) }}"
                             alt="{{ $product['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                             onerror="this.parentElement.classList.add('bg-gradient-to-br','from-blue-900','to-teal-700'); this.style.display='none'">
                    </div>

                    <!-- Dark overlay always visible at bottom -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                    <!-- Lower third — title + detail -->
                    <div class="absolute bottom-0 left-0 right-0 p-5 text-white translate-y-1 group-hover:translate-y-0 transition duration-300">
                        <h2 class="text-xl font-bold leading-tight mb-1">{{ $product['title'] }}</h2>
                        <p class="text-gray-300 text-sm leading-relaxed opacity-0 group-hover:opacity-100 transition duration-300 line-clamp-2">
                            {{ $product['short'] }}
                        </p>
                    </div>

                    <!-- Zoom icon top right -->
                    <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm rounded-full w-9 h-9 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                    </div>
                </article>
            @endforeach
        </div>
    </section>


   <!-- PRODUCT MODAL -->
    <div id="product-modal"
         class="fixed inset-0 bg-black/80 z-[999] hidden items-center justify-center p-8"
         onclick="closeProduct()">

        <!-- Modal box — not fullscreen, centered, image only -->
        <div class="relative max-w-5xl w-full rounded-2xl overflow-hidden shadow-2xl"
             onclick="event.stopPropagation()">

            <!-- Close button -->
            <button onclick="closeProduct()"
                    class="absolute top-4 right-4 z-10 bg-black/50 hover:bg-black/70 text-white w-9 h-9 rounded-full flex items-center justify-center text-xl leading-none transition">
                &times;
            </button>

            <!-- Carousel — image fills the box -->
            <div class="relative h-[70vh] bg-black flex items-center justify-center overflow-hidden">
                <div id="modal-slides" class="flex h-full transition-transform duration-500"></div>

                <!-- Prev / Next -->
                <button onclick="slideCarousel(-1)"
                        class="absolute left-3 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/70 text-white w-10 h-10 rounded-full flex items-center justify-center text-2xl transition z-10">
                    ‹
                </button>
                <button onclick="slideCarousel(1)"
                        class="absolute right-3 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/70 text-white w-10 h-10 rounded-full flex items-center justify-center text-2xl transition z-10">
                    ›
                </button>

                <!-- Dots -->
                <div id="modal-dots" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10"></div>
            </div>

        </div>
    </div>

    <script>
    const PRODUCTS = @json($products);
    let currentSlide = 0;
    let totalSlides  = 0;

    function openProduct(id) {
        const p = PRODUCTS.find(x => x.id === id);
        if (!p) return;

        currentSlide = 0;
        const slides = document.getElementById('modal-slides');
        const dots   = document.getElementById('modal-dots');
        const images = p.images.filter(Boolean);
        totalSlides  = images.length || 1;

        if (images.length > 0) {
           slides.innerHTML = images.map(src =>
    `<div class="min-w-full h-full flex-shrink-0 bg-black">
        <img src="${src}" alt=""
             style="width:100%; height:100%; object-fit:contain; display:block;"
             onload="this.style.objectFit = this.naturalWidth < this.naturalHeight ? 'cover' : 'contain';"
             onerror="this.parentElement.style.background='linear-gradient(135deg,#1e3a8a,#0f766e)'; this.style.display='none'">
     </div>`
).join('');
        } else {
            slides.innerHTML = `<div class="min-w-full h-full flex-shrink-0 flex items-center justify-center text-9xl bg-gradient-to-br from-blue-900 to-teal-700">${p.icon}</div>`;
            totalSlides = 1;
        }

        dots.innerHTML = Array.from({length: totalSlides}, (_, i) =>
            `<button onclick="goToSlide(${i})"
                     class="dot w-2.5 h-2.5 rounded-full transition ${i === 0 ? 'bg-white' : 'bg-white/40'}">
             </button>`
        ).join('');

        updateCarousel();

        const modal = document.getElementById('product-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProduct() {
        const modal = document.getElementById('product-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function slideCarousel(dir) {
        currentSlide = (currentSlide + dir + totalSlides) % totalSlides;
        updateCarousel();
    }

    function goToSlide(i) {
        currentSlide = i;
        updateCarousel();
    }

    function updateCarousel() {
        document.getElementById('modal-slides').style.transform = `translateX(-${currentSlide * 100}%)`;
        document.querySelectorAll('.dot').forEach((d, i) => {
            d.className = `dot w-2.5 h-2.5 rounded-full transition ${i === currentSlide ? 'bg-white' : 'bg-white/40'}`;
        });
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape')     closeProduct();
        if (e.key === 'ArrowLeft')  slideCarousel(-1);
        if (e.key === 'ArrowRight') slideCarousel(1);
    });
    </script>

@endsection