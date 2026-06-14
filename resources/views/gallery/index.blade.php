@extends('layouts.app')
@section('title', 'Gallery — Omnico')

@section('content')

    <!-- Hero -->
    <section class="bg-blue-900 py-24 text-white text-center">
        <div class="fade-up">
            <p class="text-teal-400 uppercase tracking-widest text-sm font-semibold mb-2">Our Operations</p>
            <h1 class="text-5xl font-bold">Gallery</h1>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-16">

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-3 justify-center mb-12 fade-up">
            @php
                $categories = ['Boats', 'Inauguration', 'Port View'];
            @endphp
            @foreach($categories as $i => $cat)
                <button onclick="filterGallery('{{ $cat }}')"
                        data-filter="{{ $cat }}"
                        class="filter-btn px-5 py-2 rounded-full text-sm font-semibold border transition
                               {{ $i === 0 ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-gray-600 border-gray-300 hover:border-teal-500 hover:text-teal-600' }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6" id="gallery-grid">

            @php
            $galleryItems = [

                // ── BOATS ────────────────────────────────────────────────
                ['category' => 'Boats', 'image' => asset('images/boats/BEAUTY.JPG'),           'title' => 'BEAUTY'],
                ['category' => 'Boats', 'image' => asset('images/boats/BRAVERY.JPG'),          'title' => 'BRAVERY'],
                ['category' => 'Boats', 'image' => asset('images/boats/FU KUO HSIN.JPG'),      'title' => 'FU KUO HSIN'],
                ['category' => 'Boats', 'image' => asset('images/boats/GENCO MUSE.JPG'),       'title' => 'GENCO MUSE'],
                ['category' => 'Boats', 'image' => asset('images/boats/GUANG RONG.JPG'),       'title' => 'GUANG RONG'],
                ['category' => 'Boats', 'image' => asset('images/boats/GUANG YANG.JPG'),       'title' => 'GUANG YANG'],
                ['category' => 'Boats', 'image' => asset('images/boats/GUANG YING.JPG'),       'title' => 'GUANG YING'],
                ['category' => 'Boats', 'image' => asset('images/boats/HENG TONG 3.jpg'),      'title' => 'HENG TONG 3'],
                ['category' => 'Boats', 'image' => asset('images/boats/HEROIC.JPG'),           'title' => 'HEROIC'],
                ['category' => 'Boats', 'image' => asset('images/boats/IKAN SAGAI.jpg'),       'title' => 'IKAN SAGAI'],
                ['category' => 'Boats', 'image' => asset('images/boats/INFINITE HOPE.jpg'),    'title' => 'INFINITE HOPE'],
                ['category' => 'Boats', 'image' => asset('images/boats/INGENIOUS.JPG'),        'title' => 'INGENIOUS'],
                ['category' => 'Boats', 'image' => asset('images/boats/LEA.jpg'),              'title' => 'LEA'],
                ['category' => 'Boats', 'image' => asset('images/boats/LUMOSO JAYA.JPG'),      'title' => 'LUMOSO JAYA'],
                ['category' => 'Boats', 'image' => asset('images/boats/OCEAN FLOWER.JPG'),     'title' => 'OCEAN FLOWER'],
                ['category' => 'Boats', 'image' => asset('images/boats/OCEAN LOVELY.JPG'),     'title' => 'OCEAN LOVELY'],
                ['category' => 'Boats', 'image' => asset('images/boats/OCEAN PEACE.jpg'),      'title' => 'OCEAN PEACE'],
                ['category' => 'Boats', 'image' => asset('images/boats/RAMBLE CLOUD.JPG'),     'title' => 'RAMBLE CLOUD'],
                ['category' => 'Boats', 'image' => asset('images/boats/RUI FU WANG.JPG'),      'title' => 'RUI FU WANG'],
                ['category' => 'Boats', 'image' => asset('images/boats/THOR BRAVE.jpg'),       'title' => 'THOR BRAVE'],
                ['category' => 'Boats', 'image' => asset('images/boats/TREASURE SUNHINE.JPG'), 'title' => 'TREASURE SUNSHINE'],
                ['category' => 'Boats', 'image' => asset('images/boats/VICTORMOUNT.jpg'),      'title' => 'VICTORMOUNT'],
                ['category' => 'Boats', 'image' => asset('images/boats/WHITE ARROW.JPG'),      'title' => 'WHITE ARROW'],
                ['category' => 'Boats', 'image' => asset('images/boats/XING AN DA.jpg'),       'title' => 'XING AN DA'],
                ['category' => 'Boats', 'image' => asset('images/boats/XING JIAN DA.JPG'),     'title' => 'XING JIAN DA'],
                ['category' => 'Boats', 'image' => asset('images/boats/XING SHUN DA.JPG'),     'title' => 'XING SHUN DA'],
                ['category' => 'Boats', 'image' => asset('images/boats/ZHAO YANG.JPG'),        'title' => 'ZHAO YANG'],

                // ── INAUGURATION ─────────────────────────────────────────
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/IMG_2206.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/IMG_2256.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/IMG_2297.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/_DSC0062.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/_DSC0103.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/_DSC0114.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/_DSC0120.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/_DSC0131.JPG'),  'title' => ''],
                ['category' => 'Inauguration', 'image' => asset('images/inauguration/_DSC0172.JPG'),  'title' => ''],

                // ── PORT VIEW ────────────────────────────────────────────
                ['category' => 'Port View', 'image' => asset('images/port/1.JPG'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/2.png'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/3.png'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/4.jpg'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/5.jpg'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/6.jpg'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/7.jpg'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/8.jpg'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/9.jpg'),   'title' => ''],
                ['category' => 'Port View', 'image' => asset('images/port/10.jpg'),  'title' => ''],
            ];
            @endphp

            @foreach($galleryItems as $item)
                <div class="fade-up gallery-item group relative rounded-2xl overflow-hidden shadow hover:shadow-xl transition cursor-pointer
                            {{ $loop->first || $item['category'] === 'Boats' ? '' : 'hidden' }}"
                     data-category="{{ $item['category'] }}"
                     onclick="openLightbox('{{ $item['image'] }}', '{{ $item['category'] }}', '{{ $item['title'] }}')">

                    <!-- Image -->
                    <div class="h-64 overflow-hidden bg-gradient-to-br from-blue-900 to-blue-700">
                        <img src="{{ $item['image'] }}"
                             alt="{{ $item['title'] }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                             onerror="this.parentElement.classList.add('flex','items-center','justify-center'); this.style.display='none'">
                    </div>

                    <!-- Lower third — only shows if title is set -->
                    @if($item['title'])
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/85 via-black/50 to-transparent p-5 translate-y-2 group-hover:translate-y-0 transition duration-300">
                        <span class="bg-teal-500 text-white text-xs px-3 py-1 rounded-full">{{ $item['category'] }}</span>
                        <p class="text-white font-bold text-sm mt-2">{{ $item['title'] }}</p>
                    </div>
                    @endif

                    <!-- Zoom icon -->
                    <div class="absolute top-3 right-3 bg-white rounded-full w-9 h-9 flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition">
                        <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                    </div>
                </div>
            @endforeach

        </div>
    </section>

    <!-- Lightbox -->
    <div id="lightbox" class="fixed inset-0 bg-black/90 z-[999] hidden items-center justify-center p-6" onclick="closeLightbox()">
        <button class="absolute top-6 right-8 text-white text-4xl font-light leading-none">&times;</button>
        <div class="max-w-4xl w-full" onclick="event.stopPropagation()">
            <img id="lightbox-img" src="" alt=""
                 class="w-full max-h-[75vh] object-contain rounded-xl mb-4">
            <div id="lightbox-info" class="text-center hidden">
                <span id="lightbox-tag" class="bg-teal-500 text-white text-xs px-3 py-1 rounded-full"></span>
                <p id="lightbox-title" class="text-white font-bold text-xl mt-3"></p>
            </div>
        </div>
    </div>

    <script>
        // Show Boats by default on load
        document.addEventListener('DOMContentLoaded', () => filterGallery('Boats'));

        function filterGallery(cat) {
            // Update active button style
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-teal-600', 'text-white', 'border-teal-600');
                btn.classList.add('bg-white', 'text-gray-600', 'border-gray-300');
            });
            const active = [...document.querySelectorAll('.filter-btn')]
                .find(b => b.dataset.filter === cat);
            if (active) {
                active.classList.add('bg-teal-600', 'text-white', 'border-teal-600');
                active.classList.remove('bg-white', 'text-gray-600', 'border-gray-300');
            }

            // Show/hide cards
            document.querySelectorAll('.gallery-item').forEach(item => {
                if (item.dataset.category === cat) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        function openLightbox(src, tag, title) {
            document.getElementById('lightbox-img').src = src;

            const info = document.getElementById('lightbox-info');
            if (title) {
                document.getElementById('lightbox-tag').textContent = tag;
                document.getElementById('lightbox-title').textContent = title;
                info.classList.remove('hidden');
            } else {
                info.classList.add('hidden');
            }

            const lb = document.getElementById('lightbox');
            lb.classList.remove('hidden');
            lb.classList.add('flex');
        }

        function closeLightbox() {
            const lb = document.getElementById('lightbox');
            lb.classList.add('hidden');
            lb.classList.remove('flex');
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>

@endsection