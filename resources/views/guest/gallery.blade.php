@extends('layouts.guest')

@section('title', 'Galeri Foto - SMKN 4 Bogor')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-teal-700 via-teal-600 to-slate-700 py-12 sm:py-16 overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-teal-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-slate-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-12 animate-fade-in-up">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4">
                Galeri Foto
            </h1>
            <p class="text-lg sm:text-xl text-teal-100 max-w-2xl mx-auto">
                Dokumentasi lengkap kegiatan, prestasi, dan momen berharga di SMKN 4 Bogor
            </p>
        </div>

        <!-- Search & Filter Section -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 animate-fade-in-up animation-delay-100">
            <form method="GET" class="space-y-4 sm:space-y-0 sm:flex gap-4 items-end">
                <!-- Search Input -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-white mb-2">
                        <i class="fas fa-search mr-2"></i>Cari Foto
                    </label>
                    <input
                        type="text"
                        name="q"
                        value="{{ $q ?? '' }}"
                        placeholder="Cari berdasarkan judul..."
                        class="w-full px-4 py-3 rounded-lg bg-white/90 hover:bg-white text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-teal-400 transition-all duration-200">
                </div>

                <!-- Category Filter -->
                <div class="sm:w-48">
                    <label class="block text-sm font-medium text-white mb-2">
                        <i class="fas fa-folder mr-2"></i>Kategori
                    </label>

                    <select
                        name="album"
                        class="w-full px-4 py-3 rounded-lg bg-white/90 hover:bg-white text-gray-900
               focus:outline-none focus:ring-2 focus:ring-teal-400 transition-all duration-200 
               appearance-none cursor-pointer"
                        onchange="this.form.submit()">

                        <option value="">Semua Kategori</option>

                        @foreach($categories as $id => $nama)
                        <option value="{{ $id }}" {{ $albumId == $id ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                        @endforeach


                    </select>
                </div>


                <!-- Search Button -->
                <button
                    type="submit"
                    class="w-full sm:w-auto px-8 py-3 bg-teal-400 hover:bg-teal-500 text-gray-900 font-bold rounded-lg transition-all duration-300 transform hover:scale-105 shadow-lg">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>

                <!-- Reset Button -->
                @if($q ?? false)
                <a
                    href="{{ route('gallery') }}"
                    class="w-full sm:w-auto px-8 py-3 bg-white/20 hover:bg-white/30 text-white font-bold rounded-lg transition-all duration-300 border border-white text-center">
                    <i class="fas fa-redo mr-2"></i>Reset
                </a>
                @endif
            </form>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-emerald-50 dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Results Info -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">
                    @if($q ?? false)
                    Hasil Pencarian: "{{ $q }}"
                    @else
                    Semua Foto
                    @endif
                </h2>
                <p class="text-gray-600 dark:text-gray-400 mt-2">
                    Menampilkan {{ $media->count() }} dari {{ $media->total() }} foto
                </p>
            </div>

            <!-- View Toggle (optional) -->
            <div class="hidden sm:flex gap-2 bg-gray-100 dark:bg-slate-800 rounded-lg p-1">
                <button class="px-4 py-2 rounded text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-700 transition-all">
                    <i class="fas fa-th-large mr-2"></i>Grid
                </button>
            </div>
        </div>

        <!-- Gallery Grid -->
        @if($media->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
            @foreach($media as $index => $item)
            <!-- Gallery Item -->
            <a href="{{ route('media.show', $item) }}" class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 cursor-pointer bg-emerald-50 dark:bg-slate-800 animate-fade-in-up block"
                style="animation-delay: {{ ($index % 12) * 50 }}ms">

                <!-- Image Container -->
                <div class="relative w-full aspect-square overflow-hidden bg-gradient-to-br from-gray-200 to-gray-300 dark:from-slate-700 dark:to-slate-800">
                    <img
                        src="{{ $item->path_or_url }}"
                        alt="{{ $item->judul ?? 'Foto' }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                        loading="lazy"
                        onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 400%22%3E%3Crect fill=%22%23e5e7eb%22 width=%22400%22 height=%22400%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 font-family=%22sans-serif%22 font-size=%2224%22 fill=%22%239ca3af%22%3EImage Not Found%3C/text%3E%3C/svg%3E'">

                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-end justify-end p-4">
                        <div class="w-full">
                            <h3 class="text-white font-bold text-lg mb-2 line-clamp-2 group-hover:line-clamp-none">
                                {{ $item->judul ?? 'Foto' }}
                            </h3>
                            <p class="text-gray-200 text-sm line-clamp-2">
                                {{ $item->deskripsi ?? 'Dokumentasi kegiatan sekolah' }}
                            </p>
                        </div>
                    </div>

                    <!-- View Icon -->
                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/30">
                            <i class="fas fa-search-plus text-white text-2xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Info Section -->
                <div class="p-4 bg-emerald-50 dark:bg-slate-800">
                    <h4 class="font-semibold text-gray-900 dark:text-white truncate mb-1">
                        {{ $item->judul ?? 'Foto' }}
                    </h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-2">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $item->created_at->format('d M Y') }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($media->hasPages())
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-gray-200 dark:border-slate-700">
            <div class="text-sm text-gray-600 dark:text-gray-400">
                Menampilkan <span class="font-semibold">{{ $media->firstItem() }}-{{ $media->lastItem() }}</span> dari <span class="font-semibold">{{ $media->total() }}</span> foto
            </div>
            <div class="flex justify-center">
                {{ $media->links('pagination::tailwind') }}
            </div>
        </div>
        @endif

        @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center py-20 px-4">
            <div class="w-24 h-24 bg-gray-100 dark:bg-slate-800 rounded-full flex items-center justify-center mb-6">
                <i class="fas fa-image text-5xl text-gray-400 dark:text-gray-600"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Tidak ada foto ditemukan</h3>
            <p class="text-gray-600 dark:text-gray-400 text-center mb-8 max-w-md">
                @if($q ?? false)
                Coba ubah kata kunci pencarian Anda atau jelajahi kategori lain
                @else
                Galeri masih kosong. Silakan kembali lagi nanti
                @endif
            </p>
            <a href="{{ route('gallery') }}" class="inline-flex items-center px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Galeri
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Lightbox Modal -->
<div
    x-data="{ showLightbox: false, selectedPhoto: {} }"
    x-show="showLightbox"
    x-cloak
    @click.self="showLightbox = false"
    @keydown.escape="showLightbox = false"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0">

    <div
        class="bg-emerald-50 dark:bg-slate-800 rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden flex flex-col"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95">

        <!-- Modal Header -->
        <div class="flex items-center justify-between p-4 sm:p-6 border-b border-gray-200 dark:border-slate-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white" x-text="selectedPhoto.title"></h3>
            <button
                @click="showLightbox = false"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
                aria-label="Tutup">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="flex-1 overflow-y-auto p-4 sm:p-6 flex flex-col lg:flex-row gap-6">
            <!-- Image -->
            <div class="flex-1 flex items-center justify-center bg-gray-100 dark:bg-slate-700 rounded-lg overflow-hidden min-h-[300px]">
                <img :src="selectedPhoto.url" :alt="selectedPhoto.title"
                    class="max-h-[60vh] w-auto object-contain">
            </div>

            <!-- Info -->
            <div class="lg:w-80 space-y-4">
                <div>
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Judul</span>
                    <p class="text-lg font-bold text-gray-900 dark:text-white mt-1 break-words" x-text="selectedPhoto.title"></p>
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deskripsi</span>
                    <p class="text-gray-700 dark:text-gray-300 mt-1 break-words" x-text="selectedPhoto.description || 'Tidak ada deskripsi'"></p>
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal Upload</span>
                    <p class="text-gray-900 dark:text-white font-semibold mt-1" x-text="selectedPhoto.date"></p>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-end gap-3 p-4 sm:p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
            <button
                @click="showLightbox = false"
                class="px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-slate-600 rounded-lg transition-colors font-medium">
                Tutup
            </button>
            <a :href="selectedPhoto.url" download
                class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors font-medium">
                <i class="fas fa-download mr-2"></i>Download
            </a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function userManager() {
    return {
        searchQuery: '',
        roleFilter: 'all',
        statusFilter: 'all',

        resetFilters() {
            this.searchQuery = '';
            this.roleFilter = 'all';
            this.statusFilter = 'all';
        },

        openDetailModal(userId) {
            // Implement detail modal
            fetch(`/admin/users/${userId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Tampilkan modal detail
                        this.showUserDetail(data.data);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengambil data pengguna');
                });
        },

        showUserDetail(userData) {
            // Buat modal detail dengan data user
            const modalHtml = `
                <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
                    <div class="bg-white dark:bg-slate-800 rounded-lg max-w-md w-full max-h-[90vh] overflow-y-auto">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Pengguna</h3>
                                <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                                    <i class="fa-solid fa-times"></i>
                                </button>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    ${userData.photo_path ? 
                                        `<img src="${userData.photo_path}" alt="${userData.name}" class="w-16 h-16 rounded-full">` :
                                        `<div class="w-16 h-16 rounded-full bg-teal-500 flex items-center justify-center text-white font-semibold text-xl">
                                            ${userData.name.charAt(0)}
                                        </div>`
                                    }
                                    <div>
                                        <h4 class="font-semibold text-gray-900 dark:text-white">${userData.name}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">${userData.email}</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400">Role:</span>
                                        <span class="ml-2 font-medium text-gray-900 dark:text-white">${userData.role}</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400">Status:</span>
                                        <span class="ml-2 font-medium ${userData.status ? 'text-green-600' : 'text-red-600'}">
                                            ${userData.status ? 'Aktif' : 'Nonaktif'}
                                        </span>
                                    </div>
                                    <div class="col-span-2">
                                        <span class="text-gray-600 dark:text-gray-400">Bergabung:</span>
                                        <span class="ml-2 font-medium text-gray-900 dark:text-white">${userData.created_at}</span>
                                    </div>
                                    <div class="col-span-2">
                                        <span class="text-gray-600 dark:text-gray-400">Terakhir Login:</span>
                                        <span class="ml-2 font-medium text-gray-900 dark:text-white">${userData.last_login_at}</span>
                                    </div>
                                </div>
                                ${userData.bio ? `
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400">Bio:</span>
                                        <p class="mt-1 text-gray-900 dark:text-white">${userData.bio}</p>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Tambahkan modal ke body
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        },

        closeModal() {
            const modal = document.querySelector('.fixed.inset-0');
            if (modal) {
                modal.remove();
            }
        },

        openEditModal(userId) {
            // Redirect ke halaman edit atau buka modal edit
            window.location.href = `/admin/users/${userId}/edit`;
        },

        toggleUserStatus(userId, newStatus) {
            if (confirm('Anda yakin ingin mengubah status pengguna ini?')) {
                fetch(`/admin/users/${userId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengubah status');
                });
            }
        },

        resetUserPassword(userId) {
            if (confirm('Reset password pengguna ini? Email notifikasi akan dikirim.')) {
                fetch(`/admin/users/${userId}/reset-password`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat reset password');
                });
            }
        },

        deleteUser(userId) {
            if (confirm('Hapus pengguna ini? Tindakan ini tidak dapat dibatalkan.')) {
                fetch(`/admin/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus pengguna');
                });
            }
        }
    };
}
</script>
@endpush

@push('styles')
<style>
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

    @keyframes blob {

        0%,
        100% {
            transform: translate(0, 0) scale(1);
        }

        33% {
            transform: translate(30px, -50px) scale(1.1);
        }

        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
        opacity: 0;
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .animation-delay-100 {
        animation-delay: 100ms;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }
</style>
@endpush