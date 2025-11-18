@extends('layouts.guest')

@section('title', 'Home - SMKN 4 Bogor Galeri Foto')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen bg-gradient-to-br from-[#1a3a3a] via-[#2a4a4a] to-[#1a3a3a] overflow-hidden flex items-center">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-[#d4af37] rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-[#8b4513] rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 w-80 h-80 bg-[#d4af37] rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-4000"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Text Content -->
            <div class="text-white animate-fade-in">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Selamat Datang di <span class="text-[#d4af37]">SMKN 4 Bogor</span>
                </h1>
                <p class="text-lg sm:text-xl text-gray-300 mb-8 leading-relaxed">
                   a picture is a moments that never fades
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('gallery') }}" class="inline-flex items-center justify-center px-8 py-4 bg-[#d4af37] hover:bg-[#e5c158] text-gray-900 font-bold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-images mr-2"></i>
                        Lihat Galeri
                    </a>
                    <a href="#tentang" class="inline-flex items-center justify-center px-8 py-4 bg-white/20 hover:bg-white/30 text-white font-bold rounded-lg transition-all duration-300 border-2 border-white backdrop-blur-sm">
                        <i class="fas fa-arrow-down mr-2"></i>
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            
            <!-- Illustration -->
            <div class="hidden lg:flex items-center justify-center animate-float">
                <div class="relative w-full max-w-md">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#d4af37] to-[#8b4513] rounded-3xl blur-2xl opacity-20"></div>
                    <div class="relative bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20">
                        <div class="aspect-square bg-gradient-to-br from-[#d4af37] to-[#8b4513] rounded-2xl flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-8xl opacity-80"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <i class="fas fa-chevron-down text-white text-2xl"></i>
    </div>
</section>

<!-- About Preview Section -->
<section id="tentang" class="py-16 sm:py-24 bg-gray-50 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Mengapa Memilih SMKN 4 Bogor?
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Kami menyediakan pendidikan berkualitas dengan fasilitas modern dan prestasi yang telah diakui secara nasional
            </p>
        </div>
        
        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1: Jurusan -->
            <div class="group bg-white dark:bg-slate-700 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 p-8 animate-fade-in-up animation-delay-100">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-book text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    4 Jurusan Unggulan
                </h3>
                <ul class="space-y-3 text-gray-600 dark:text-gray-400">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-blue-500"></i>
                        <span>PPLG (Rekayasa Perangkat Lunak)</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-blue-500"></i>
                        <span>TP (Teknik Pendingin)</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-blue-500"></i>
                        <span>TO (Teknik Otomotif)</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-blue-500"></i>
                        <span>TJKT (Teknik Jaringan Komputer)</span>
                    </li>
                </ul>
            </div>
            
            <!-- Card 2: Fasilitas -->
            <div class="group bg-white dark:bg-slate-700 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 p-8 animate-fade-in-up animation-delay-200">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-flask text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    Fasilitas Lengkap
                </h3>
                <ul class="space-y-3 text-gray-600 dark:text-gray-400">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500"></i>
                        <span>Laboratorium Komputer Modern</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500"></i>
                        <span>Workshop Teknik Lengkap</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500"></i>
                        <span>Studio Multimedia</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500"></i>
                        <span>Perpustakaan Digital</span>
                    </li>
                </ul>
            </div>
            
            <!-- Card 3: Prestasi -->
            <div class="group bg-white dark:bg-slate-700 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 p-8 animate-fade-in-up animation-delay-300">
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-trophy text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    Prestasi Gemilang
                </h3>
                <ul class="space-y-3 text-gray-600 dark:text-gray-400">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-yellow-500"></i>
                        <span>Juara Lomba Nasional</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-yellow-500"></i>
                        <span>Kompetisi Internasional</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-yellow-500"></i>
                        <span>Sertifikasi Internasional</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-yellow-500"></i>
                        <span>Alumni Sukses Profesional</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview Section -->
<section class="py-16 sm:py-24 bg-white dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Galeri Foto Terbaru
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Dokumentasi kegiatan, prestasi, dan momen berharga di SMKN 4 Bogor
            </p>
        </div>
        
        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @for ($i = 1; $i <= 6; $i++)
            <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 animate-fade-in-up" style="animation-delay: {{ $i * 100 }}ms">
                <!-- Image -->
                <div class="relative h-64 sm:h-72 bg-gradient-to-br from-blue-400 to-purple-500 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-{{ 1600000000 + $i * 100000 }}?w=500&h=500&fit=crop" 
                         alt="Galeri Foto {{ $i }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                        <div class="p-6 w-full">
                            <h3 class="text-white font-bold text-lg mb-2">
                                @switch($i)
                                    @case(1)
                                        Kegiatan Belajar Mengajar
                                    @break
                                    @case(2)
                                        Workshop Teknik
                                    @break
                                    @case(3)
                                        Kompetisi Siswa
                                    @break
                                    @case(4)
                                        Upacara Bendera
                                    @break
                                    @case(5)
                                        Praktik Laboratorium
                                    @break
                                    @case(6)
                                        Acara Sekolah
                                    @break
                                @endswitch
                            </h3>
                            <p class="text-gray-200 text-sm">Dokumentasi kegiatan sekolah</p>
                        </div>
                    </div>
                </div>
            </div>
            @endfor
        </div>
        
        <!-- View All Button -->
        <div class="flex justify-center animate-fade-in-up animation-delay-700">
            <a href="{{ route('gallery') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-[#1a3a3a] to-[#2a4a4a] hover:from-[#0f2626] hover:to-[#1a3a3a] text-[#d4af37] font-bold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg border-2 border-[#d4af37]">
                <i class="fas fa-arrow-right mr-2"></i>
                Lihat Semua Galeri
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 sm:py-24 bg-gradient-to-r from-[#1a3a3a] to-[#2a4a4a] relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=%2760%27 height=%2760%27 viewBox=%270 0 60 60%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cg fill=%27none%27 fill-rule=%27evenodd%27%3E%3Cg fill=%27%23ffffff%27 fill-opacity=%270.1%27%3E%3Cpath d=%27M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z%27/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6 animate-fade-in-up">
            Ingin Tahu Lebih Banyak?
        </h2>
        <p class="text-lg sm:text-xl text-gray-300 mb-8 animate-fade-in-up animation-delay-100">
            Hubungi kami untuk informasi lebih lanjut tentang pendaftaran, program, dan fasilitas SMKN 4 Bogor
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up animation-delay-200">
            <a href="#kontak" class="inline-flex items-center justify-center px-8 py-4 bg-[#d4af37] hover:bg-[#e5c158] text-gray-900 font-bold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-envelope mr-2"></i>
                Hubungi Kami
            </a>
            <a href="{{ route('gallery') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white/20 hover:bg-white/30 text-white font-bold rounded-lg transition-all duration-300 border-2 border-white backdrop-blur-sm">
                <i class="fas fa-phone mr-2"></i>
                Telepon
            </a>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
    @keyframes blob {
        0%, 100% {
            transform: translate(0, 0) scale(1);
        }
        33% {
            transform: translate(30px, -50px) scale(1.1);
        }
        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
        opacity: 0;
    }
    
    .animate-fade-in {
        animation: fadeIn 1s ease-out forwards;
    }
    
    .animation-delay-100 {
        animation-delay: 100ms;
    }
    
    .animation-delay-200 {
        animation-delay: 200ms;
    }
    
    .animation-delay-300 {
        animation-delay: 300ms;
    }
    
    .animation-delay-700 {
        animation-delay: 700ms;
    }
</style>
@endpush
