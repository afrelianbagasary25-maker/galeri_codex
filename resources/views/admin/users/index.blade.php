@extends('layouts.admin_tailwind')

@section('title', 'Manajemen Pengguna')

@section('content')
<div x-data="userManager()" x-cloak class="min-h-screen bg-gray-50 dark:bg-slate-900 overflow-x-hidden">
    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 mb-6">
            <a href="{{ route('admin.dashboard') }}" class="text-teal-600 hover:text-teal-700 font-medium">Dashboard</a>
            <i class="fa-solid fa-chevron-right text-xs"></i>
            <span class="text-gray-900 dark:text-white font-medium">Manajemen Pengguna</span>
        </div>

        <!-- Header Section -->
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 sm:mb-8 gap-4">
            <div class="min-w-0">
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 dark:text-white mb-2">Manajemen Pengguna</h1>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Monitor dan kelura akun pengguna galeri sekolah</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.users.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-lg shadow-md font-semibold transition-all duration-200 hover:shadow-lg text-sm sm:text-base flex-shrink-0">
                    <i class="fa-solid fa-user-plus text-base sm:text-lg"></i>
                    <span class="hidden sm:inline">Tambah Pengguna</span>
                    <span class="sm:hidden">Tambah</span>
                </a>
                <a href="{{ route('admin.users.export') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 sm:px-6 py-2.5 sm:py-3 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 rounded-lg shadow-md font-semibold transition-all duration-200 hover:shadow-lg text-sm sm:text-base flex-shrink-0">
                    <i class="fa-solid fa-download text-base sm:text-lg"></i>
                    <span class="hidden sm:inline">Export Data</span>
                    <span class="sm:hidden">Export</span>
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6 sm:mb-8">
            <!-- Total Users -->
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-teal-500 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium">Total Pengguna</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mt-1 sm:mt-2">{{ $stats['total'] }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-teal-100 dark:bg-teal-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-users text-lg sm:text-2xl text-teal-600"></i>
                    </div>
                </div>
            </div>

            <!-- Admin Users -->
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-blue-500 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium">Admin Aktif</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mt-1 sm:mt-2">{{ $stats['admins'] }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-shield text-lg sm:text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Guest Users -->
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-purple-500 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium">Guest Aktif</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mt-1 sm:mt-2">{{ $stats['guests'] }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-user text-lg sm:text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>

            <!-- Active Users -->
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-green-500 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium">Pengguna Aktif</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mt-1 sm:mt-2">{{ $stats['active'] }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-check-circle text-lg sm:text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <!-- Inactive Users -->
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-4 sm:p-6 border-l-4 border-red-500 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm font-medium">Nonaktif</p>
                        <p class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white mt-1 sm:mt-2">{{ $stats['inactive'] }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-ban text-lg sm:text-2xl text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-4 sm:p-6 mb-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
                <!-- Search Box -->
                <div class="sm:col-span-2 lg:col-span-2">
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Cari Pengguna</label>
                    <div class="relative">
                        <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input type="text" x-model="searchQuery" placeholder="Nama atau email..."
                            class="w-full h-9 sm:h-10 pl-10 pr-4 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 dark:bg-slate-700 dark:text-white text-xs sm:text-sm transition-all">
                    </div>
                </div>

                <!-- Role Filter -->
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role</label>
                    <select x-model="roleFilter" class="w-full h-9 sm:h-10 px-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 dark:bg-slate-700 dark:text-white text-xs sm:text-sm transition-all appearance-none bg-right pr-8 bg-no-repeat" style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22><polyline points=%226 9 12 15 18 9%22></polyline></svg>'); background-position: right 6px center; background-size: 18px;">
                        <option value="all">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="guest">Guest</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                    <select x-model="statusFilter" class="w-full h-9 sm:h-10 px-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 dark:bg-slate-700 dark:text-white text-xs sm:text-sm transition-all appearance-none bg-right pr-8 bg-no-repeat" style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22><polyline points=%226 9 12 15 18 9%22></polyline></svg>'); background-position: right 6px center; background-size: 18px;">
                        <option value="all">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>

                <!-- Reset Button -->
                <div class="flex items-end">
                    <button @click="resetFilters()" x-show="searchQuery || roleFilter !== 'all' || statusFilter !== 'all'" x-transition
                        class="w-full h-9 sm:h-10 px-3 sm:px-4 text-teal-600 hover:text-teal-700 hover:bg-teal-50 dark:hover:bg-teal-900/20 rounded-lg transition-all flex items-center justify-center gap-2 text-xs sm:text-sm font-medium">
                        <i class="fa-solid fa-rotate-left text-sm"></i>
                        <span class="hidden sm:inline">Reset</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Users Table - Desktop View -->
        <div class="hidden lg:block bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-teal-600 to-teal-700 text-white sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold">Pengguna</th>
                            <th class="px-4 py-3 text-left font-semibold">Email</th>
                            <th class="px-4 py-3 text-left font-semibold">Role</th>
                            <th class="px-4 py-3 text-left font-semibold">Status</th>
                            <th class="px-4 py-3 text-center font-semibold">Media</th>
                            <th class="px-4 py-3 text-center font-semibold">Komentar</th>
                            <th class="px-4 py-3 text-left font-semibold text-xs">Terakhir Login</th>
                            <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                            <!-- Pengguna -->
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    @if($user->photo_path)
                                    <img src="{{ $user->photo_path }}" alt="{{ $user->name }}"
                                        class="w-8 h-8 rounded-full object-cover border border-gray-200 dark:border-slate-600">
                                    @else
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-white font-semibold text-xs bg-teal-500">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-900 dark:text-white truncate text-sm">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">ID: {{ $user->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Email -->
                            <td class="px-4 py-3">
                                <span class="text-gray-600 dark:text-gray-300 text-sm truncate block">{{ $user->email }}</span>
                            </td>

                            <!-- Role -->
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold
                                {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300' }}">
                                    <i class="mr-1 {{ $user->role === 'admin' ? 'fa-solid fa-shield' : 'fa-solid fa-user' }}"></i>
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold
                                {{ $user->status ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' }}">
                                    <i class="mr-1 {{ $user->status ? 'fa-solid fa-check-circle' : 'fa-solid fa-ban' }}"></i>
                                    {{ $user->status ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            <!-- Media Count -->
                            <td class="px-4 py-3 text-center">
                                <span class="font-semibold text-gray-900 dark:text-white text-sm">{{ $user->media_count }}</span>
                            </td>

                            <!-- Comments Count -->
                            <td class="px-4 py-3 text-center">
                                <span class="font-semibold text-gray-900 dark:text-white text-sm">{{ $user->comments_count }}</span>
                            </td>

                            <!-- Terakhir Login -->
                            <td class="px-4 py-3">
                                <span class="text-gray-600 dark:text-gray-300 text-xs">
                                    {{ $user->last_login_at ? $user->last_login_at->format('d M Y') : 'Belum pernah' }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <button @click="openDetailModal({{ $user->id }})"
                                        class="p-1.5 text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-900/20 rounded transition-colors"
                                        title="Lihat detail">
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </button>
                                    <button @click="openEditModal({{ $user->id }})"
                                        class="p-1.5 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded transition-colors"
                                        title="Edit profil">
                                        <i class="fa-solid fa-pen text-sm"></i>
                                    </button>
                                    <button @click="toggleUserStatus({{ $user->id }}, {{ $user->status ? 'false' : 'true' }})"
                                        class="p-1.5 text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-900/20 rounded transition-colors"
                                        title="{{ $user->status ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fa-solid fa-power-off text-sm"></i>
                                    </button>
                                    <button @click="resetUserPassword({{ $user->id }})"
                                        class="p-1.5 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded transition-colors"
                                        title="Reset password">
                                        <i class="fa-solid fa-key text-sm"></i>
                                    </button>
                                    <button @click="deleteUser({{ $user->id }})"
                                        class="p-1.5 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded transition-colors"
                                        title="Hapus pengguna">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fa-solid fa-users text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                                    <p class="text-gray-600 dark:text-gray-400 font-medium">Tidak ada pengguna ditemukan</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Users Card View - Mobile -->
        <div class="lg:hidden space-y-4">
            @forelse($users as $user)
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-4 border border-gray-200 dark:border-slate-700">
                <!-- Header dengan Nama dan Status -->
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        @if($user->photo_path)
                        <img src="{{ $user->photo_path }}" alt="{{ $user->name }}"
                            class="w-12 h-12 rounded-full object-cover border-2 border-gray-200 dark:border-slate-600 flex-shrink-0">
                        @else
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-semibold text-sm bg-teal-500 flex-shrink-0">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">ID: {{ $user->id }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold flex-shrink-0 ml-2
                    {{ $user->status ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' }}">
                        {{ $user->status ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <!-- Email dan Role -->
                <div class="space-y-2 mb-3 pb-3 border-b border-gray-200 dark:border-slate-700">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-gray-400 text-sm w-4"></i>
                        <span class="text-sm text-gray-600 dark:text-gray-300 truncate">{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-tag text-gray-400 text-sm w-4"></i>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                        {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                </div>

                <!-- Aktivitas -->
                <div class="grid grid-cols-3 gap-2 mb-3 pb-3 border-b border-gray-200 dark:border-slate-700">
                    <div class="text-center">
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->media_count }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Media</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->comments_count }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Komentar</p>
                    </div>
                    <div class="text-center">
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->likes_count ?? 0 }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Likes</p>
                    </div>
                </div>

                <!-- Terakhir Login -->
                <div class="flex items-center gap-2 mb-3 pb-3 border-b border-gray-200 dark:border-slate-700">
                    <i class="fa-solid fa-clock text-gray-400 text-sm"></i>
                    <span class="text-sm text-gray-600 dark:text-gray-300">
                        {{ $user->last_login_at ? $user->last_login_at->format('d M Y H:i') : 'Belum pernah login' }}
                    </span>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-5 gap-2">
                    <button @click="openDetailModal({{ $user->id }})"
                        class="p-2 text-teal-600 hover:bg-teal-50 dark:hover:bg-teal-900/20 rounded transition-colors flex items-center justify-center"
                        title="Lihat detail">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                    <button @click="openEditModal({{ $user->id }})"
                        class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded transition-colors flex items-center justify-center"
                        title="Edit profil">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                    <button @click="toggleUserStatus({{ $user->id }}, {{ $user->status ? 'false' : 'true' }})"
                        class="p-2 text-orange-600 hover:bg-orange-50 dark:hover:bg-orange-900/20 rounded transition-colors flex items-center justify-center"
                        title="{{ $user->status ? 'Nonaktifkan' : 'Aktifkan' }}">
                        <i class="fa-solid fa-power-off"></i>
                    </button>
                    <button @click="resetUserPassword({{ $user->id }})"
                        class="p-2 text-purple-600 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded transition-colors flex items-center justify-center"
                        title="Reset password">
                        <i class="fa-solid fa-key"></i>
                    </button>
                    <button @click="deleteUser({{ $user->id }})"
                        class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded transition-colors flex items-center justify-center"
                        title="Hapus pengguna">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
            @empty
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-12 text-center">
                <div class="flex flex-col items-center justify-center">
                    <i class="fa-solid fa-users text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <p class="text-gray-600 dark:text-gray-400 font-medium">Tidak ada pengguna ditemukan</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                Menampilkan <span class="font-semibold">{{ $users->firstItem() }}-{{ $users->lastItem() }}</span> dari <span class="font-semibold">{{ $users->total() }}</span> pengguna
            </p>
            <div class="overflow-x-auto">
                {{ $users->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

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
                // TODO: Implement detail modal
                console.log('Open detail for user:', userId);
            },

            openEditModal(userId) {
                // TODO: Implement edit modal
                console.log('Open edit for user:', userId);
            },

            toggleUserStatus(userId, newStatus) {
                if (confirm('Anda yakin ingin mengubah status pengguna ini?')) {
                    fetch(`/admin/users/${userId}/toggle-status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                status: newStatus
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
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

@endsection