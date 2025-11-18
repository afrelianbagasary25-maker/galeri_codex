@extends('layouts.guest')

@section('title', 'Home - SMKN 4 Bogor Galeri Foto')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen bg-gradient-to-br from-teal-700 via-teal-600 to-slate-700 overflow-hidden flex items-center">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-teal-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-slate-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute top-1/2 left-1/2 w-80 h-80 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Text Content -->
            <div class="text-white animate-fade-in">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Selamat Datang di <span class="text-yellow-300"> Gallery SMKN 4 Bogor</span>
                </h1>
                <p class="text-lg sm:text-xl text-teal-100 mb-8 leading-relaxed">
                    a picture is a moments that never fades
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('gallery') }}" class="inline-flex items-center justify-center px-8 py-4 bg-emerald-400 hover:bg-emerald-500 text-gray-900 font-bold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <i class="fas fa-images mr-2"></i>
                        Lihat Galeri
                    </a>
                    <a href="#tentang" class="inline-flex items-center justify-center px-8 py-4 bg-white/20 hover:bg-white/30 text-white font-bold rounded-lg transition-all duration-300 border-2 border-white backdrop-blur-sm">
                        <i class="fas fa-arrow-down mr-2"></i>
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            
            <!-- School Logo -->
            <div class="hidden lg:flex items-center justify-center animate-float">
                <div class="relative w-full max-w-md">
                    <div class="absolute inset-0 bg-gradient-to-r from-yellow-300 to-orange-300 rounded-3xl blur-2xl opacity-30"></div>
                    <div class="relative bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20">
                        <div class="aspect-square bg-white/20 rounded-2xl flex items-center justify-center overflow-hidden">
                            @if(file_exists(public_path('images/logo smkn4.jpg')))
                                <img src="{{ asset('images/logo smkn4.jpg') }}" alt="Logo SMKN 4 Bogor" class="w-full h-full object-contain p-4">
                            @else
                                <i class="fas fa-graduation-cap text-white text-8xl opacity-80"></i>
                            @endif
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

<!-- Featured Photos Section -->
<section class="py-16 sm:py-24 bg-emerald-50 dark:bg-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Foto Unggulan
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Koleksi foto terbaik dan paling berkesan dari berbagai kegiatan sekolah
            </p>
        </div>

        <!-- Featured Gallery Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <!-- Featured Item 1 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 cursor-pointer bg-gray-200 dark:bg-slate-700 animate-fade-in-up" style="animation-delay: 100ms">
                <div class="relative w-full aspect-video overflow-hidden bg-gradient-to-br from-gray-300 to-gray-400 dark:from-slate-600 dark:to-slate-700">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-star text-6xl text-yellow-400 opacity-30"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-end justify-end p-6">
                        <div class="w-full">
                            <h3 class="text-white font-bold text-xl mb-2">Prestasi Unggulan</h3>
                            <p class="text-gray-200 text-sm">Momen terbaik dari pencapaian siswa</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Item 2 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 cursor-pointer bg-gray-200 dark:bg-slate-700 animate-fade-in-up" style="animation-delay: 200ms">
                <div class="relative w-full aspect-video overflow-hidden bg-gradient-to-br from-gray-300 to-gray-400 dark:from-slate-600 dark:to-slate-700">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-trophy text-6xl text-amber-500 opacity-30"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-end justify-end p-6">
                        <div class="w-full">
                            <h3 class="text-white font-bold text-xl mb-2">Kompetisi Juara</h3>
                            <p class="text-gray-200 text-sm">Kemenangan dan penghargaan bergengsi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Item 3 -->
            <div class="group relative overflow-hidden rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 cursor-pointer bg-gray-200 dark:bg-slate-700 animate-fade-in-up" style="animation-delay: 300ms">
                <div class="relative w-full aspect-video overflow-hidden bg-gradient-to-br from-gray-300 to-gray-400 dark:from-slate-600 dark:to-slate-700">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-heart text-6xl text-red-400 opacity-30"></i>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-end justify-end p-6">
                        <div class="w-full">
                            <h3 class="text-white font-bold text-xl mb-2">Momen Berkesan</h3>
                            <p class="text-gray-200 text-sm">Kenangan indah bersama keluarga besar sekolah</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Preview Section -->
<section id="tentang" class="py-16 sm:py-24 bg-white dark:bg-slate-900">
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
        
        @if($recentPhotos->count() > 0)
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
    @foreach($recentPhotos as $index => $photo)
    <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 animate-fade-in-up" style="animation-delay: {{ ($index + 1) * 100 }}ms">
        <!-- Image -->
        <div class="relative h-64 sm:h-72 bg-gradient-to-br from-blue-400 to-purple-500 overflow-hidden">
            @if($photo->path_or_url)
                <img src="{{ $photo->path_or_url }}" 
                     alt="{{ $photo->judul ?? $photo->title ?? 'Media' }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-400 to-purple-500">
                    <i class="fas fa-image text-white text-4xl opacity-50"></i>
                </div>
            @endif
            ...
        </div>
    </div>
    @endforeach
</div>
@endif
        
        <!-- View All Button -->
        <div class="flex justify-center animate-fade-in-up animation-delay-700">
            <a href="{{ route('gallery') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-bold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-images mr-2"></i>
                Lihat Semua Galeri
            </a>
        </div>
    </div>
</section>

<!-- Upcoming Agendas Section -->
<section class="py-16 sm:py-24 bg-white dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Agenda Terbaru
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Jadwal kegiatan dan acara mendatang di SMKN 4 Bogor
            </p>
        </div>

        @if($upcomingAgendas->count() > 0)
        <!-- Agendas Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($upcomingAgendas as $index => $agenda)
            <div class="group relative bg-white dark:bg-slate-800 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden animate-fade-in-up" style="animation-delay: {{ ($index + 1) * 100 }}ms">
                <!-- Header with gradient -->
                <div class="h-2 bg-gradient-to-r from-teal-600 to-teal-500"></div>
                
                <!-- Content -->
                <div class="p-6">
                    <!-- Status Badge -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                            @if($agenda->status === 'aktif') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                            @elseif($agenda->status === 'selesai') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                            @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                            @endif">
                            {{ ucfirst($agenda->status) }}
                        </span>
                        <span class="text-xs font-medium text-teal-600 dark:text-teal-400">
                            {{ ucfirst($agenda->kategori) }}
                        </span>
                    </div>

                    <!-- Title -->
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2">
                        {{ $agenda->judul }}
                    </h3>

                    <!-- Date & Time -->
                    <div class="flex items-center text-gray-600 dark:text-gray-400 text-sm mb-3">
                        <i class="fas fa-calendar-days text-teal-500 mr-2"></i>
                        <span>{{ $agenda->tanggal_mulai->format('d M Y') }}</span>
                    </div>

                    <!-- Time -->
                    <div class="flex items-center text-gray-600 dark:text-gray-400 text-sm mb-3">
                        <i class="fas fa-clock text-teal-500 mr-2"></i>
                        <span>{{ $agenda->tanggal_mulai->format('H:i') }} WIB</span>
                    </div>

                    <!-- Location -->
                    @if($agenda->lokasi)
                    <div class="flex items-center text-gray-600 dark:text-gray-400 text-sm mb-4">
                        <i class="fas fa-map-marker-alt text-teal-500 mr-2"></i>
                        <span>{{ $agenda->lokasi }}</span>
                    </div>
                    @endif

                    <!-- Description -->
                    @if($agenda->deskripsi)
                    <p class="text-gray-700 dark:text-gray-300 text-sm line-clamp-2 mb-4">
                        {{ $agenda->deskripsi }}
                    </p>
                    @endif

                    <!-- View Detail Link -->
                    <a href="{{ route('agenda.show', $agenda) }}" class="inline-flex items-center text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 text-sm font-medium transition">
                        Lihat Detail
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="flex justify-center animate-fade-in-up animation-delay-700">
            <a href="{{ route('agenda') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 text-white font-bold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                <i class="fas fa-calendar-days mr-2"></i>
                Lihat Semua Agenda
            </a>
        </div>
        @else
        <div class="text-center py-12">
            <i class="fas fa-calendar-xmark text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600 dark:text-gray-400 text-lg">Belum ada agenda yang ditambahkan</p>
        </div>
        @endif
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
