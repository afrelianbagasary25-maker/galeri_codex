<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMKN 4 Bogor - Galeri Foto Sekolah')</title>
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap Icons (untuk ikon bi-*) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Alpine.js untuk interaktivitas -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        /* Smooth transitions */
        a, button {
            transition: all 0.3s ease;
        }
        
        /* Navbar active state */
        .nav-link {
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #d4af37;
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .nav-link.active {
            color: #d4af37;
            font-weight: 600;
        }
    </style>

    <!-- CSRF Token untuk fetch/AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>
    
    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-slate-900">
    <!-- Navbar -->
    <nav x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 bg-[#1a3a3a] dark:bg-[#0f2626] shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                
                <!-- Logo & School Name -->
                <div class="flex items-center gap-3 flex-shrink-0">
                    @if(file_exists(public_path('images/logo-smk.png')))
                        <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMKN 4 Bogor" class="h-10 sm:h-12 w-auto">
                    @else
                        <div class="h-10 sm:h-12 w-10 sm:w-12 bg-[#8b4513] rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-lg sm:text-xl"></i>
                        </div>
                    @endif
                    
                    <div class="hidden sm:block">
                        <h1 class="text-lg sm:text-xl font-bold text-white">SMKN 4 Bogor</h1>
                        <p class="text-xs sm:text-sm text-gray-300">Galeri Foto Sekolah</p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="nav-link text-gray-300 hover:text-[#d4af37] font-medium {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('gallery') }}" class="nav-link text-gray-300 hover:text-[#d4af37] font-medium {{ request()->routeIs('gallery') ? 'active' : '' }}">
                        Galeri
                    </a>
                    <a href="{{ route('agenda') }}" class="nav-link text-gray-300 hover:text-[#d4af37] font-medium {{ request()->routeIs('agenda') ? 'active' : '' }}">
                        Agenda
                    </a>
                    <a href="{{ route('contact') }}" class="nav-link text-gray-300 hover:text-[#d4af37] font-medium {{ request()->routeIs('contact') ? 'active' : '' }}">
                        Kontak
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 text-[#d4af37] hover:text-white bg-transparent hover:bg-[#d4af37]/10 rounded-lg transition-all duration-300 text-sm font-medium border border-[#d4af37]/30 hover:border-[#d4af37]">
                            <i class="fas fa-lock text-sm"></i>
                            <span>Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-4 py-2 text-white bg-[#d4af37] hover:bg-[#c0952f] rounded-lg transition-all duration-300 text-sm font-medium shadow-sm">
                            <i class="fas fa-user-plus text-sm"></i>
                            <span>Register</span>
                        </a>
                    @else
                        <form action="{{ route('logout') }}" method="POST" class="inline-block">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-white bg-red-600 hover:bg-red-700 rounded-lg transition-all duration-300 text-sm font-medium">
                                <i class="fas fa-sign-out-alt text-sm"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    @endguest
                </div>
                
                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="lg:hidden p-2 rounded-lg hover:bg-[#d4af37]/10 transition-colors">
                    <i class="fas fa-bars text-xl text-gray-300" :class="{ 'hidden': mobileMenuOpen }"></i>
                    <i class="fas fa-times text-xl text-gray-300" :class="{ 'hidden': !mobileMenuOpen }"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:leave="transition ease-in duration-150"
                 class="lg:hidden pb-4 border-t border-[#d4af37]/20">
                <a href="{{ route('home') }}" 
                   class="block px-4 py-2 text-gray-300 hover:bg-[#d4af37]/10 hover:text-[#d4af37] rounded-lg transition-colors {{ request()->routeIs('home') ? 'bg-[#d4af37]/10 text-[#d4af37] font-semibold' : '' }}"
                   @click="mobileMenuOpen = false">
                    <i class="fas fa-home mr-2"></i> Home
                </a>
                <a href="{{ route('gallery') }}" 
                   class="block px-4 py-2 text-gray-300 hover:bg-[#d4af37]/10 hover:text-[#d4af37] rounded-lg transition-colors {{ request()->routeIs('gallery') ? 'bg-[#d4af37]/10 text-[#d4af37] font-semibold' : '' }}"
                   @click="mobileMenuOpen = false">
                    <i class="fas fa-images mr-2"></i> Galeri
                </a>
                <a href="{{ route('agenda') }}" 
                   class="block px-4 py-2 text-gray-300 hover:bg-[#d4af37]/10 hover:text-[#d4af37] rounded-lg transition-colors {{ request()->routeIs('agenda') ? 'bg-[#d4af37]/10 text-[#d4af37] font-semibold' : '' }}"
                   @click="mobileMenuOpen = false">
                    <i class="fas fa-calendar-days mr-2"></i> Agenda
                </a>
                <a href="{{ route('contact') }}" 
                   class="block px-4 py-2 text-gray-300 hover:bg-[#d4af37]/10 hover:text-[#d4af37] rounded-lg transition-colors {{ request()->routeIs('contact') ? 'bg-[#d4af37]/10 text-[#d4af37] font-semibold' : '' }}"
                   @click="mobileMenuOpen = false">
                    <i class="fas fa-envelope mr-2"></i> Kontak
                </a>

                @guest
                    <a href="{{ route('login') }}" 
                       class="block px-4 py-2 text-gray-300 hover:bg-[#d4af37]/10 hover:text-[#d4af37] rounded-lg transition-colors border border-[#d4af37]/30 hover:border-[#d4af37] mt-2"
                       @click="mobileMenuOpen = false">
                        <i class="fas fa-lock mr-2"></i> Login
                    </a>
                    <a href="{{ route('register') }}" 
                       class="block px-4 py-2 mt-2 text-white bg-[#d4af37] hover:bg-[#c0952f] rounded-lg transition-colors text-center"
                       @click="mobileMenuOpen = false">
                        <i class="fas fa-user-plus mr-2"></i> Register
                    </a>
                @else
                    <form action="{{ route('logout') }}" method="POST" class="mt-2" @submit.prevent="$el.submit(); mobileMenuOpen = false">
                        @csrf
                        <button type="submit" 
                                class="w-full block px-4 py-2 text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors text-left">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-[#1a3a3a] dark:bg-[#0f2626] text-gray-300 dark:text-gray-400 mt-16 sm:mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- About Section -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        @if(file_exists(public_path('images/logo-smk.png')))
                            <img src="{{ asset('images/logo-smk.png') }}" alt="Logo SMKN 4 Bogor" class="h-8 w-auto">
                        @else
                            <div class="h-8 w-8 bg-[#8b4513] rounded flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-sm"></i>
                            </div>
                        @endif
                        <h3 class="text-lg font-bold text-white">SMKN 4 Bogor</h3>
                    </div>
                    <p class="text-sm text-gray-400">Galeri Foto Sekolah - Dokumentasi kegiatan dan prestasi siswa</p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Menu Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-[#d4af37] transition-colors">Home</a></li>
                        <li><a href="#tentang" class="hover:text-[#d4af37] transition-colors">Tentang</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-[#d4af37] transition-colors">Galeri</a></li>
                        <li><a href="#kontak" class="hover:text-[#d4af37] transition-colors">Kontak</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-map-marker-alt text-[#d4af37] mt-1 flex-shrink-0"></i>
                            <span>Jl. Raya Tajur, Kp. Buntar, Muarasari, Bogor</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-phone text-[#d4af37] flex-shrink-0"></i>
                            <span>(0251) 8242411</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-envelope text-[#d4af37] flex-shrink-0"></i>
                            <span>info@smkn4bogor.sch.id</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Social Media -->
                <div>
                    <h4 class="text-white font-semibold mb-4">Ikuti Kami</h4>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-[#d4af37] rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-[#d4af37] rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-[#d4af37] rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-700 hover:bg-[#d4af37] rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Divider -->
            <div class="border-t border-gray-700 pt-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-gray-400">
                    <p>&copy; 2025 SMKN 4 Bogor. Semua hak cipta dilindungi.</p>
                    <div class="flex gap-6">
                        <a href="#" class="hover:text-[#d4af37] transition-colors">Kebijakan Privasi</a>
                        <a href="#" class="hover:text-[#d4af37] transition-colors">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    @stack('scripts')
</body>
</html>
