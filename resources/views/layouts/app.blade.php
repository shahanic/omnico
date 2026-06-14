<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Omnico Natural Resources, Inc.')</title>
    <meta name="description" content="@yield('meta_description', 'We are committed to make Ilocos Norte natural resources into LIFE.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .fade-up {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.9s ease, transform 0.9s ease;
}

.fade-up.show {
    opacity: 1;
    transform: translateY(0);}
    
        html {
            scroll-behavior: smooth;
        }

        .nav-link {
            transition: color 0.3s ease;
        }

        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-white text-gray-800 font-sans antialiased">

    <!-- Navbar -->
    <nav id="navbar" class="fixed top-0 w-full z-50 bg-white shadow transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">

            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Omnico Logo"
                    class="h-12 w-auto"
                >
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-8">

                <a href="{{ route('home') }}"
                   class="nav-link text-sm font-semibold uppercase tracking-wide {{ request()->routeIs('home') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">
                    Home
                </a>

                <a href="{{ route('services.index') }}"
                   class="nav-link text-sm font-semibold uppercase tracking-wide {{ request()->routeIs('services*') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">
                    Services
                </a>

                <a href="{{ route('products.index') }}"
                   class="nav-link text-sm font-semibold uppercase tracking-wide {{ request()->routeIs('products*') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">
                    Products
                </a>

                <a href="{{ route('gallery.index') }}"
                   class="nav-link text-sm font-semibold uppercase tracking-wide {{ request()->routeIs('gallery*') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">
                    Gallery
                </a>

                <a href="{{ route('contact') }}"
                   class="nav-link text-sm font-semibold uppercase tracking-wide {{ request()->routeIs('contact') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">
                    Contact Us
                </a>

                <a href="{{ route('about') }}"
                   class="nav-link text-sm font-semibold uppercase tracking-wide {{ request()->routeIs('about') ? 'text-blue-700' : 'text-gray-600 hover:text-blue-700' }}">
                    About Us
                </a>
            </div>

            <!-- CTA Button -->
            <a href="{{ route('request.quote') }}"
               class="hidden md:inline-block bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-full hover:bg-blue-800 transition">
                Request Quote
            </a>

            <!-- Mobile Button -->
            <button id="mobile-toggle" class="md:hidden text-gray-700">
                <svg class="w-6 h-6"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu"
             class="hidden md:hidden bg-white border-t px-6 py-4 flex flex-col gap-4">

            <a href="{{ route('home') }}"
               class="text-sm font-semibold uppercase text-blue-700">
                Home
            </a>

            <a href="{{ route('services.index') }}"
               class="text-sm font-semibold uppercase text-gray-600">
                Services
            </a>

            <a href="{{ route('products.index') }}"
               class="text-sm font-semibold uppercase text-gray-600">
                Products
            </a>

            <a href="{{ route('gallery.index') }}"
               class="text-sm font-semibold uppercase text-gray-600">
                Gallery
            </a>

            <a href="{{ route('contact') }}"
               class="text-sm font-semibold uppercase text-gray-600">
                Contact Us
            </a>

            <a href="{{ route('about') }}"
               class="text-sm font-semibold uppercase text-gray-600">
                About Us
            </a>

            <a href="{{ route('request.quote') }}"
               class="bg-blue-700 text-white text-center py-2 rounded-full text-sm font-semibold">
                Request Quote
            </a>

        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 pt-16 pb-8 mt-20">

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">

            <div>
                <div class="flex items-center gap-3 mb-4">

                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Omnico Logo"
                        class="h-10 w-auto"
                    >
                </div>

                <p class="text-sm leading-relaxed">
                    "We are committed to make Ilocos Norte's natural resources into LIFE"
                </p>
            </div>

            <div>
                <p class="text-white font-semibold mb-4">
                    Quick Links
                </p>

                <div class="flex flex-col gap-2 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                    <a href="{{ route('services.index') }}" class="hover:text-white transition">Services</a>
                    <a href="{{ route('products.index') }}" class="hover:text-white transition">Products</a>
                    <a href="{{ route('gallery.index') }}" class="hover:text-white transition">Gallery</a>
                    <a href="{{ route('about') }}" class="hover:text-white transition">About Us</a>
                    <a href="{{ route('contact') }}" class="hover:text-white transition">Contact Us</a>
                </div>
            </div>

            <div>
                <p class="text-white font-semibold mb-4">
                    Contact
                </p>

                <div class="flex flex-col gap-2 text-sm">
                    <p>📍 Ilocos Norte, Philippines</p>
                    <p>📧 hello@omnico.com</p>
                    <p>📞 +63 xxx xxx xxxx</p>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-800 pt-6 text-center text-sm">
            © {{ date('Y') }} Omnico Natural Resources, Inc. All rights reserved.
        </div>

    </footer>

    <script>
        const mobileToggle = document.getElementById('mobile-toggle');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.fade-up').forEach(element => {
            observer.observe(element);
        });

        document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.fade-up');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
            }
        });
    }, {
        threshold: 0.15
    });

    elements.forEach(el => observer.observe(el));
});
    </script>

</body>
</html>