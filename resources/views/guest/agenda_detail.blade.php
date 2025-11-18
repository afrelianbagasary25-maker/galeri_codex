@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white dark:from-slate-900 dark:to-slate-800">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-teal-700 via-teal-600 to-slate-700 text-white py-12 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-teal-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-slate-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        </div>
        
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('agenda') }}" class="inline-flex items-center text-teal-100 hover:text-white mb-4 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i>Kembali ke Agenda
            </a>
            <h1 class="text-3xl sm:text-4xl font-bold mb-2">{{ $agenda->judul }}</h1>
            <div class="flex flex-wrap gap-3 items-center">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                    @if($agenda->status === 'aktif') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                    @elseif($agenda->status === 'selesai') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                    @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                    @endif">
                    {{ ucfirst($agenda->status) }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/20 text-white">
                    <i class="fa-solid fa-tag mr-2"></i>{{ ucfirst($agenda->kategori) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Description Section -->
        @if($agenda->deskripsi)
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6 sm:p-8 mb-8">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fa-solid fa-align-left text-teal-500 mr-3"></i>Deskripsi
            </h2>
            <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-left whitespace-pre-wrap">
                {{ $agenda->deskripsi }}
            </p>
        </div>
        @endif

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Timeline -->
            <div class="lg:col-span-2">
                <!-- Jadwal Kegiatan -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
                        <i class="fa-solid fa-calendar-days text-teal-500 mr-3"></i>Jadwal Kegiatan
                    </h2>

                    <div class="space-y-6">
                        <!-- Start Time -->
                        <div class="flex gap-4 pb-6 border-b border-gray-200 dark:border-slate-700">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-teal-100 dark:bg-teal-900">
                                    <i class="fa-solid fa-play text-teal-600 dark:text-teal-400"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Mulai</h3>
                                <p class="mt-2 text-base font-semibold text-gray-900 dark:text-white">
                                    {{ $agenda->tanggal_mulai->format('d M Y') }}
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Pukul {{ $agenda->tanggal_mulai->format('H:i') }} WIB
                                </p>
                            </div>
                        </div>

                        <!-- End Time (if available) -->
                        @if($agenda->tanggal_selesai)
                        <div class="flex gap-4 pb-6 border-b border-gray-200 dark:border-slate-700">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-green-100 dark:bg-green-900">
                                    <i class="fa-solid fa-stop text-green-600 dark:text-green-400"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Selesai</h3>
                                <p class="mt-2 text-base font-semibold text-gray-900 dark:text-white">
                                    {{ $agenda->tanggal_selesai->format('d M Y') }}
                                </p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Pukul {{ $agenda->tanggal_selesai->format('H:i') }} WIB
                                </p>
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-12 w-12 rounded-lg bg-blue-100 dark:bg-blue-900">
                                    <i class="fa-solid fa-hourglass-end text-blue-600 dark:text-blue-400"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide">Durasi</h3>
                                <p class="mt-2 text-base font-semibold text-gray-900 dark:text-white">
                                    @php
                                        $diff = $agenda->tanggal_selesai->diff($agenda->tanggal_mulai);
                                        $hours = $diff->h;
                                        $minutes = $diff->i;
                                        $duration = '';
                                        if ($hours > 0) $duration .= $hours . ' jam ';
                                        if ($minutes > 0) $duration .= $minutes . ' menit';
                                        echo $duration ?: '0 menit';
                                    @endphp
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Location Card -->
                @if($agenda->lokasi)
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-3 flex items-center">
                        <i class="fa-solid fa-map-marker-alt text-teal-500 mr-2"></i>Lokasi
                    </h3>
                    <p class="text-gray-900 dark:text-white font-medium">
                        {{ $agenda->lokasi }}
                    </p>
                </div>
                @endif

                <!-- Category Card -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-3 flex items-center">
                        <i class="fa-solid fa-tag text-teal-500 mr-2"></i>Kategori
                    </h3>
                    <div class="inline-flex items-center px-3 py-2 rounded-full text-xs font-semibold bg-teal-100 dark:bg-teal-900 text-teal-800 dark:text-teal-200">
                        @if($agenda->kategori === 'akademik')
                            <i class="fa-solid fa-book mr-2"></i>Akademik
                        @elseif($agenda->kategori === 'ekstrakurikuler')
                            <i class="fa-solid fa-star mr-2"></i>Ekstrakurikuler
                        @else
                            <i class="fa-solid fa-megaphone mr-2"></i>Umum
                        @endif
                    </div>
                </div>

                <!-- Status Card -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-3 flex items-center">
                        <i class="fa-solid fa-flag text-teal-500 mr-2"></i>Status
                    </h3>
                    <div class="inline-flex items-center px-3 py-2 rounded-full text-xs font-semibold
                        @if($agenda->status === 'aktif') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                        @elseif($agenda->status === 'selesai') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                        @endif">
                        @if($agenda->status === 'aktif')
                            <i class="fa-solid fa-circle-check mr-2"></i>Aktif
                        @elseif($agenda->status === 'selesai')
                            <i class="fa-solid fa-check-double mr-2"></i>Selesai
                        @else
                            <i class="fa-solid fa-ban mr-2"></i>Dibatalkan
                        @endif
                    </div>
                </div>

                <!-- Info Card -->
                <div class="bg-gradient-to-br from-teal-50 to-teal-100 dark:from-slate-700 dark:to-slate-800 rounded-lg shadow-md p-6 border border-teal-200 dark:border-teal-700">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                        <i class="fa-solid fa-info-circle text-teal-600 dark:text-teal-400 mr-2"></i>Informasi
                    </h3>
                    <ul class="space-y-3 text-xs text-gray-700 dark:text-gray-300">
                        <li class="pb-3 border-b border-teal-200 dark:border-teal-700">
                            <span class="font-semibold text-gray-900 dark:text-white block">Dibuat</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ $agenda->created_at->format('d M Y H:i') }}</span>
                        </li>
                        <li class="pb-3 border-b border-teal-200 dark:border-teal-700">
                            <span class="font-semibold text-gray-900 dark:text-white block">Diperbarui</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ $agenda->updated_at->format('d M Y H:i') }}</span>
                        </li>
                        @if($agenda->user)
                        <li>
                            <span class="font-semibold text-gray-900 dark:text-white block">Oleh</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ $agenda->user->name }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-12 text-center">
            <a href="{{ route('agenda') }}" class="inline-flex items-center px-6 py-3 bg-teal-500 hover:bg-teal-600 text-white rounded-lg transition font-medium">
                <i class="fa-solid fa-arrow-left mr-2"></i>Kembali ke Daftar Agenda
            </a>
        </div>
    </div>
</div>
@endsection
