@extends('layouts.admin_tailwind')

@section('title', 'Media')

@section('content')
<div x-data="mediaIndexData()" x-cloak class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Daftar Media</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Kelola semua foto dan video galeri sekolah Anda</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('admin.media.create') }}"
                class="inline-flex items-center px-5 py-2.5 bg-primary hover:bg-primary-dark text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                <i class="fa-solid fa-plus mr-2"></i>
                Tambah Media
            </a>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
    <div class="p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-lg flex items-center justify-between">
        <div class="flex items-center">
            <i class="fa-solid fa-circle-check text-emerald-500 mr-3"></i>
            <span class="text-emerald-800 dark:text-emerald-300 font-medium">{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    @endif

    <!-- Filters & Controls -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search Box -->
            <div class="lg:col-span-2">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                    <input
                        type="text"
                        x-model="searchQuery"
                        placeholder="Cari media berdasarkan nama..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all">
                </div>
            </div>

            <!-- Filter Type -->
            <div class="relative">
                <select
                    x-model="filterType"
                    class="w-full px-4 py-2.5 pr-10 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white cursor-pointer appearance-none transition-all">
                    <option value="all">Semua Tipe</option>
                    <option value="foto">Foto</option>
                    <option value="video">Video</option>
                </select>
                <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
            </div>

            <!-- Sort & View Toggle -->
            <div class="flex gap-2">
                <div class="flex-1 relative">
                    <select
                        x-model="sortBy"
                        class="w-full px-4 py-2.5 pr-10 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white cursor-pointer appearance-none transition-all">
                        <option value="newest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                        <option value="name-asc">Nama A-Z</option>
                        <option value="name-desc">Nama Z-A</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                </div>

                <!-- View Toggle -->
                <div class="flex border border-gray-300 dark:border-slate-600 rounded-lg overflow-hidden">
                    <button
                        @click="viewMode = 'grid'"
                        :class="viewMode === 'grid' ? 'bg-primary text-white' : 'bg-white dark:bg-slate-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-600'"
                        class="px-3 py-2.5 transition-colors" title="Grid View">
                        <i class="fa-solid fa-grid-2"></i>
                    </button>
                    <button
                        @click="viewMode = 'list'"
                        :class="viewMode === 'list' ? 'bg-primary text-white' : 'bg-white dark:bg-slate-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-600'"
                        class="px-3 py-2.5 border-l border-gray-300 dark:border-slate-600 transition-colors" title="List View">
                        <i class="fa-solid fa-list"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Grid View -->
    @if($media->count() > 0)
    <div x-show="viewMode === 'grid'" x-cloak class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($media as $item)
        <!-- Media Card -->
        <figure class="bg-white dark:bg-slate-800 rounded-xl shadow-md border border-gray-200 dark:border-slate-700 overflow-hidden hover:shadow-xl hover:border-teal-300 dark:hover:border-teal-600 transition-all duration-300 transform hover:scale-[1.02] flex flex-col h-full group cursor-pointer"
            @click="previewData = {
                        url: '{{ $item->path_or_url }}',
                        title: '{{ $item->judul ?? 'Media' }}',
                        type: '{{ $item->tipe ?? '-' }}',
                        size: '{{ (\Illuminate\Support\Facades\Storage::disk('public')->exists($item->path_or_url ?? '') ? number_format(\Illuminate\Support\Facades\Storage::disk('public')->size($item->path_or_url) / 1024, 1) . ' KB' : '-') }}',
                        date: '{{ $item->created_at->format('d M Y') }}'
                    }; showPreview = true">

            <!-- Thumbnail Container -->
            <div class="relative w-full aspect-video bg-gray-200 dark:bg-slate-700 overflow-hidden">
                @if(($item->tipe ?? null) === 'foto')
                <img src="{{ $item->path_or_url }}"
                    alt="{{ $item->judul ?? 'Media' }}"
                    class="w-full h-full object-cover group-hover:brightness-110 transition-all duration-500"
                    loading="lazy"
                    onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22400%22 height=%22300%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 font-family=%22sans-serif%22 font-size=%2224%22 fill=%22%239ca3af%22%3EImage Not Found%3C/text%3E%3C/svg%3E'">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-purple-500 to-purple-700">
                    <i class="fa-solid fa-video text-6xl text-white opacity-80"></i>
                </div>
                @endif

                <!-- Subtle Gradient Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>

            <!-- Content Section -->
            <div class="p-5 flex-1 flex flex-col">
                <!-- Title -->
                <h3 class="font-semibold text-gray-900 dark:text-white text-base mb-3 line-clamp-2 group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors" title="{{ $item->judul ?? 'Media' }}">
                    {{ $item->judul ?? 'Media' }}
                </h3>

                <!-- Category Badge -->
                @if($item->kategori)
                <div class="mb-3">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-teal-50 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 hover:bg-teal-100 dark:hover:bg-teal-900/50 transition-colors">
                        <i class="fa-solid fa-folder mr-2 text-sm"></i>
                        {{ $item->kategori->nama }}
                    </span>
                </div>
                @endif

                <!-- Meta Information -->
                <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400 mb-4 flex-1">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-database w-4 h-4 text-gray-400 flex-shrink-0"></i>
                        <span class="font-medium">
                            @php
                            $itemSize = (\Illuminate\Support\Facades\Storage::disk('public')->exists($item->path_or_url ?? '')
                            ? \Illuminate\Support\Facades\Storage::disk('public')->size($item->path_or_url)
                            : null);
                            @endphp
                            {{ $itemSize ? number_format($itemSize / 1024, 1) . ' KB' : '-' }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-calendar w-4 h-4 text-gray-400 flex-shrink-0"></i>
                        <span class="font-medium">{{ $item->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-{{ ($item->tipe ?? '') === 'foto' ? 'image' : 'video' }} w-4 h-4 text-gray-400 flex-shrink-0"></i>
                        <span class="font-medium uppercase text-xs">{{ strtoupper($item->tipe ?? 'MEDIA') }}</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-center gap-3 pt-3 border-t border-gray-100 dark:border-slate-700">
                    <button
                        @click.stop="previewData = {
                                url: '{{ $item->path_or_url }}',
                                title: '{{ $item->judul ?? 'Media' }}',
                                type: '{{ $item->tipe ?? '-' }}',
                                size: '{{ (\Illuminate\Support\Facades\Storage::disk('public')->exists($item->path_or_url ?? '') ? number_format(\Illuminate\Support\Facades\Storage::disk('public')->size($item->path_or_url) / 1024, 1) . ' KB' : '-') }}',
                                date: '{{ $item->created_at->format('d M Y') }}'
                            }; showPreview = true"
                        class="p-2 bg-teal-50 hover:bg-teal-100 dark:bg-teal-900/20 dark:hover:bg-teal-900/40 text-teal-600 dark:text-teal-400 rounded-md transition-colors"
                        title="Lihat preview">
                        <i class="fa-solid fa-eye text-base"></i>
                    </button>
                    <a href="{{ route('admin.media.edit', $item->id) }}"
                        @click.stop
                        class="p-2 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-md transition-colors"
                        title="Edit media">
                        <i class="fa-solid fa-pen text-base"></i>
                    </a>
                    <button
                        @click.stop="deleteUrl = '{{ route('admin.media.destroy', $item->id) }}'; showDelete = true"
                        class="p-2 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 text-red-600 dark:text-red-400 rounded-md transition-colors"
                        title="Hapus media">
                        <i class="fa-solid fa-trash text-base"></i>
                    </button>
                </div>
            </div>
        </figure>
        @endforeach
    </div>

    <!-- Media List View -->
    <div x-show="viewMode === 'list'" x-cloak class="bg-white dark:bg-slate-800 rounded-lg shadow-md border border-gray-200 dark:border-slate-700 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-slate-700 border-b border-gray-200 dark:border-slate-600">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Media</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Ukuran</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                    @foreach($media as $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 dark:bg-slate-700 flex-shrink-0">
                                    @if(($item->tipe ?? null) === 'foto')
                                    <img src="{{ $item->path_or_url }}"
                                        alt="{{ $item->judul ?? 'Media' }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center bg-purple-200 dark:bg-purple-900">
                                        <i class="fa-solid fa-video text-purple-600 dark:text-purple-300"></i>
                                    </div>
                                    @endif
                                </div>
                                <span class="font-medium text-gray-900 dark:text-white truncate">{{ $item->judul ?? 'Media' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ ($item->tipe ?? '') === 'foto' ? 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/40 dark:text-cyan-300' : 'bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300' }}">
                                {{ strtoupper($item->tipe ?? 'MEDIA') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                            @php
                            function getCloudinaryFileSize($url) {
                            try {
                            if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
                            return null;
                            }

                            // Ubah URL cloudinary menjadi .json metadata
                            $parsed = parse_url($url);
                            $path = $parsed['path']; // /image/upload/v123/media/filename.jpg

                            // Hilangkan ekstensi (".jpg", ".png", dll)
                            $pathWithoutExt = preg_replace('/\.[^.]+$/', '', $path);

                            $jsonUrl = $parsed['scheme'] . '://' . $parsed['host'] . $pathWithoutExt . '.json';

                            $json = @file_get_contents($jsonUrl);
                            if (!$json) return null;

                            $data = json_decode($json, true);

                            return $data['bytes'] ?? null;
                            } catch (\Exception $e) {
                            return null;
                            }
                            }

                            $size = getCloudinaryFileSize($item->path_or_url);
                            @endphp

                            {{ $size ? number_format($size / 1024, 1) . ' KB' : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                            {{ $item->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-3">
                                <button
                                    @click="previewData = {
                                            url: '{{ $item->path_or_url }}',
                                            title: '{{ $item->judul ?? 'Media' }}',
                                            type: '{{ $item->tipe ?? '-' }}',
                                            size: '{{ $size ? number_format($size / 1024, 1) . ' KB' : '-' }}',
                                            date: '{{ $item->created_at->format('d M Y') }}'
                                        }; showPreview = true"
                                    class="text-cyan-600 hover:text-cyan-900 dark:text-cyan-400 dark:hover:text-cyan-300 transition-colors"
                                    title="Lihat">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                                <a href="{{ route('admin.media.edit', $item->id) }}"
                                    class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 transition-colors"
                                    title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <button
                                    @click="deleteUrl = '{{ route('admin.media.destroy', $item->id) }}'; showDelete = true"
                                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors"
                                    title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($media->hasPages())
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4">
        <div class="text-sm text-gray-600 dark:text-gray-400">
            Menampilkan <span class="font-semibold">{{ $media->firstItem() }}-{{ $media->lastItem() }}</span> dari <span class="font-semibold">{{ $media->total() }}</span> media
        </div>
        <div class="flex justify-center">
            {{ $media->links() }}
        </div>
    </div>
    @endif

    @else
    <!-- Empty State -->
    <div class="flex flex-col items-center justify-center py-20 px-4">
        <div class="w-24 h-24 bg-gray-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-6">
            <i class="fa-solid fa-image text-5xl text-gray-400 dark:text-gray-600"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Belum ada media yang diunggah</h3>
        <p class="text-gray-600 dark:text-gray-400 text-center mb-8 max-w-md">
            Mulai bangun galeri sekolah Anda dengan mengunggah foto atau video pertama
        </p>
        <a href="{{ route('admin.media.create') }}"
            class="inline-flex items-center px-6 py-3 bg-primary hover:bg-primary-dark text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
            <i class="fa-solid fa-plus mr-2"></i>
            Tambah Media Pertama
        </a>
    </div>
    @endif

    <!-- Preview Modal -->
    <div
        x-show="showPreview"
        x-cloak
        @click.self="showPreview = false"
        @keydown.escape="showPreview = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95">

            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200 dark:border-slate-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Pratinjau Media</h3>
                <button @click="showPreview = false"
                    class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
                    aria-label="Tutup modal">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row gap-6">
                    <!-- Image Preview -->
                    <div class="flex-1 flex items-center justify-center bg-gray-100 dark:bg-slate-700 rounded-lg overflow-hidden min-h-[300px]">
                        <img :src="previewData.url" :alt="previewData.title"
                            class="max-h-[60vh] w-auto object-contain">
                    </div>

                    <!-- Media Details -->
                    <div class="lg:w-80 space-y-4">
                        <div>
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Judul</span>
                            <p class="text-lg font-bold text-gray-900 dark:text-white mt-1 break-words" x-text="previewData.title"></p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tipe</span>
                                <p class="text-gray-900 dark:text-white font-semibold mt-1" x-text="previewData.type?.toUpperCase()"></p>
                            </div>
                            <div>
                                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ukuran</span>
                                <p class="text-gray-900 dark:text-white font-semibold mt-1" x-text="previewData.size"></p>
                            </div>
                        </div>

                        <div>
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal Upload</span>
                            <p class="text-gray-900 dark:text-white font-semibold mt-1" x-text="previewData.date"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                <button @click="showPreview = false"
                    class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-600 rounded-lg transition-colors font-medium">
                    Tutup
                </button>
                <a :href="previewData.url" download
                    class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-lg transition-colors font-medium">
                    <i class="fa-solid fa-download mr-2"></i>
                    Download
                </a>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div
        x-show="showDelete"
        x-cloak
        @click.self="showDelete = false"
        @keydown.escape="showDelete = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
        x-transition>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95">

            <!-- Warning Icon -->
            <div class="flex items-center justify-center w-16 h-16 mx-auto bg-red-100 dark:bg-red-900/30 rounded-full mb-4">
                <i class="fa-solid fa-triangle-exclamation text-3xl text-red-600 dark:text-red-400"></i>
            </div>

            <!-- Content -->
            <h3 class="text-xl font-bold text-center text-gray-900 dark:text-white mb-2">Hapus Media</h3>
            <p class="text-center text-gray-600 dark:text-gray-400 mb-2">
                Apakah Anda yakin ingin menghapus media ini?
            </p>
            <p class="text-center text-sm text-gray-500 dark:text-gray-500 mb-6">
                Tindakan ini tidak dapat dibatalkan dan file yang dihapus tidak dapat dikembalikan.
            </p>

            <!-- Actions -->
            <div class="flex items-center gap-3">
                <button @click="showDelete = false"
                    class="flex-1 px-4 py-2.5 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-lg transition-colors font-medium">
                    Batal
                </button>
                <form :action="deleteUrl" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors font-medium">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function mediaIndexData() {
        return {
            viewMode: 'grid',
            filterType: 'all',
            sortBy: 'newest',
            searchQuery: '',
            showPreview: false,
            previewData: {},
            showDelete: false,
            deleteUrl: '',
            loading: false,
            pollInterval: null,
            lastMediaCount: {
                {
                    $media - > total()
                }
            },

            init() {
                this.startPolling();
            },

            startPolling() {
                // Check for new media every 2 seconds
                this.pollInterval = setInterval(() => {
                    this.checkForUpdates();
                }, 2000);
            },

            async checkForUpdates() {
                try {
                    const response = await fetch('{{ route('
                        admin.media.index ') }}?ajax=1', {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                    if (response.ok) {
                        const html = await response.text();
                        const parser = new DOMParser();
                        const newDoc = parser.parseFromString(html, 'text/html');

                        // Get current views
                        const gridView = document.querySelector('div[x-show="viewMode === \'grid\'"]');
                        const listView = document.querySelector('div[x-show="viewMode === \'list\'"]');

                        // Get new views from response
                        const newGridView = newDoc.querySelector('div[x-show="viewMode === \'grid\'"]');
                        const newListView = newDoc.querySelector('div[x-show="viewMode === \'list\'"]');

                        // Update grid if content changed
                        if (gridView && newGridView) {
                            const gridChanged = gridView.innerHTML.trim() !== newGridView.innerHTML.trim();
                            if (gridChanged) {
                                gridView.innerHTML = newGridView.innerHTML;
                                Alpine.scan(gridView);
                            }
                        }

                        // Update list if content changed
                        if (listView && newListView) {
                            const listChanged = listView.innerHTML.trim() !== newListView.innerHTML.trim();
                            if (listChanged) {
                                listView.innerHTML = newListView.innerHTML;
                                Alpine.scan(listView);
                            }
                        }

                        // Update pagination if exists
                        const paginationContainer = document.querySelector('div.pt-4');
                        const newPaginationContainer = newDoc.querySelector('div.pt-4');
                        if (paginationContainer && newPaginationContainer) {
                            const paginationChanged = paginationContainer.innerHTML.trim() !== newPaginationContainer.innerHTML.trim();
                            if (paginationChanged) {
                                paginationContainer.innerHTML = newPaginationContainer.innerHTML;
                                Alpine.scan(paginationContainer);
                            }
                        }
                    }
                } catch (err) {
                    console.error('Update check error:', err);
                }
            },

            destroy() {
                if (this.pollInterval) clearInterval(this.pollInterval);
            }
        };
    }

    // Cleanup when leaving page
    document.addEventListener('beforeunload', function() {
        const el = document.querySelector('[x-data*="mediaIndexData"]');
        if (el && el.__x && el.__x.destroy) {
            el.__x.destroy();
        }
    });
</script>
@endpush
@endsection