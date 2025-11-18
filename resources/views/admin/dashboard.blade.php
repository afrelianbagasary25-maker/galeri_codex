@extends('layouts.admin_tailwind')

@section('title', 'Dashboard')

@section('content')
<!-- Greeting Section -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
        Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}! 👋
    </h1>
    <p class="text-gray-600 dark:text-gray-400">
        Berikut adalah ringkasan aktivitas galeri sekolah
    </p>
</div>

<!-- Statistics Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Total Foto -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Foto</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['total_foto'] ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-lg bg-teal-100 dark:bg-teal-900/30 flex items-center justify-center">
                <i class="fa-solid fa-camera text-2xl text-teal-600 dark:text-teal-400"></i>
            </div>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Kategori</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['total_kategori'] ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                <i class="fa-solid fa-folder text-2xl text-blue-600 dark:text-blue-400"></i>
            </div>
        </div>
    </div>

    <!-- Total Video -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Video</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['total_video'] ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                <i class="fa-solid fa-video text-2xl text-purple-600 dark:text-purple-400"></i>
            </div>
        </div>
    </div>

    <!-- Total Like -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Like</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['total_like'] ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-lg bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                <i class="fa-solid fa-thumbs-up text-2xl text-orange-600 dark:text-orange-400"></i>
            </div>
        </div>
    </div>

    <!-- Total Komentar -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Komentar</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['total_komentar'] ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-lg bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                <i class="fa-solid fa-comment text-2xl text-red-600 dark:text-red-400"></i>
            </div>
        </div>
    </div>

    <!-- Total Pengguna -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition-all duration-300 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Pengguna</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $stats['total_pengguna'] ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 rounded-lg bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                <i class="fa-solid fa-users text-2xl text-purple-600 dark:text-purple-400"></i>
            </div>
        </div>
    </div>
</div>

<div class="space-y-6 mt-6">
    <!-- Media Terbaru -->
    <section class="bg-white dark:bg-slate-800 rounded-2xl shadow-md p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Media Terbaru</h2>
            <a href="{{ route('admin.media.create') }}" class="inline-flex items-center px-3 py-1.5 rounded-full bg-primary text-white text-xs font-medium hover:bg-primary-light transition">
                <i class="fa-solid fa-plus mr-1.5"></i>
                Tambah Media
            </a>
        </div>

        @if(($stats['recent_media'] ?? collect())->isEmpty())
            <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                <i class="fa-solid fa-image-portrait text-4xl mb-3"></i>
                <p class="text-sm">Belum ada media. Tambahkan media pertama Anda.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-slate-700">
                <table class="min-w-full text-sm">
                    <thead class="bg-gradient-to-r from-primary-dark via-primary to-primary-light text-white">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold">Thumbnail</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold">Judul</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold">Tipe</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold">Pengguna</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold">Tanggal</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700 bg-white dark:bg-slate-800">
                        @foreach($stats['recent_media'] ?? [] as $media)
                            <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/60 transition">
                                <td class="px-3 py-2">
                                    <img src="{{ asset('storage/' . ($media->path_or_url ?? '')) }}" alt="{{ $media->judul ?? 'Media' }}" class="w-12 h-12 rounded-md object-cover">
                                </td>
                                <td class="px-3 py-2 font-medium text-gray-900 dark:text-gray-100">
                                    {{ $media->judul ?? $media->title ?? 'Media' }}
                                </td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                        {{ ucfirst($media->tipe ?? 'Media') }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">
                                    {{ optional($media->user)->name ?? 'Tidak diketahui' }}
                                </td>
                                <td class="px-3 py-2 text-gray-600 dark:text-gray-300">
                                    {{ optional($media->created_at)->format('d M Y') }}
                                </td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        Aktif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- Aktivitas Terbaru -->
    <section class="bg-white dark:bg-slate-800 rounded-2xl shadow-md p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white">Aktivitas Terbaru</h2>
        </div>

        @if(($stats['activities'] ?? collect())->isEmpty())
            <div class="flex flex-col items-center justify-center py-10 text-gray-400">
                <i class="fa-solid fa-timeline text-4xl mb-3"></i>
                <p class="text-sm">Belum ada aktivitas terbaru.</p>
            </div>
        @else
            <div class="relative">
                <div class="absolute left-4 top-0 bottom-0 border-l border-dashed border-primary/40"></div>
                <ul class="space-y-4">
                    @foreach($stats['activities'] as $activity)
                        <li class="relative pl-10">
                            <div class="absolute left-2.5 top-1.5 w-3 h-3 rounded-full bg-white border-2 border-primary"></div>
                            <div class="bg-graybg-light dark:bg-slate-700/70 rounded-xl px-4 py-3 shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ $activity['type'] }}
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-300">
                                            {{ $activity['desc'] }}
                                        </p>
                                    </div>
                                    <span class="text-xs text-gray-400">
                                        {{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </section>
</div>
@endsection
