<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>

<body class="antialiased bg-gray-50">
    <header x-data="{ open: false }" class="bg-white shadow fixed top-0 left-0 right-0 z-50">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <!-- Logo + Image -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <img src="{{ asset('assets/riaulogo.png') }}" alt="Logo" class="h-8 w-8">
                <span class="text-xl font-bold text-blue-600">Riau Pariwisata</span>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium">Home</a>
                <a href="{{ route('destination') }}"
                    class="text-gray-700 hover:text-blue-600 font-medium">Destinations</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-medium">About</a>
                <a href="{{ route('filament.admin.auth.login') }}"
                    class="ml-4 px-4 py-2 rounded bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                    Login
                </a>
            </nav>

            <!-- Mobile Button -->
            <button @click="open = !open" class="md:hidden text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" class="md:hidden bg-white border-t border-gray-200">
            <nav class="flex flex-col px-6 py-4 space-y-2">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium">Home</a>
                <a href="{{ route('destination') }}"
                    class="text-gray-700 hover:text-blue-600 font-medium">Destinations</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-600 font-medium">About</a>
                <a href="{{ route('filament.admin.auth.login') }}"
                    class="ml-4 px-4 py-2 rounded bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                    Login
                </a>
            </nav>
        </div>
    </header>

    <main class="pt-12">
        {{ $slot }}
    </main>

    <footer class="bg-[#295943] text-white py-12">
        <div class="max-w-7xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- About -->
            <div>
                <h3 class="text-xl font-semibold mb-4">About Us</h3>
                <p class="text-sm text-gray-200 leading-relaxed">
                    Discover your next adventure with us. We provide curated destinations and
                    travel experiences to make your journey unforgettable.
                </p>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-xl font-semibold mb-4">Contact</h3>
                <ul class="space-y-2 text-gray-200 text-sm">
                    <li>Email: <a href="mailto:info@travel.com" class="hover:underline">info@travel.com</a></li>
                    <li>Phone: <a href="tel:+6281234567890" class="hover:underline">+62 812 3456 7890</a></li>
                    <li>Address: Jl. Example No. 123, Pekanbaru, Riau</li>
                </ul>
            </div>

            <!-- Social Media -->
            <div>
                <h3 class="text-xl font-semibold mb-4">Follow Us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-gray-300" aria-label="Facebook">
                        <i class="fab fa-facebook-f text-lg"></i>
                    </a>
                    <a href="#" class="hover:text-gray-300" aria-label="Twitter">
                        <i class="fab fa-twitter text-lg"></i>
                    </a>
                    <a href="#" class="hover:text-gray-300" aria-label="Instagram">
                        <i class="fab fa-instagram text-lg"></i>
                    </a>
                    <a href="#" class="hover:text-gray-300" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in text-lg"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bottom -->
        <div class="mt-10 border-t border-gray-500 pt-6 text-center text-sm text-gray-300">
            © {{ date('Y') }} Riau Pariwisata. All rights reserved.
        </div>
    </footer>


    @livewireScripts
</body>

</html>
