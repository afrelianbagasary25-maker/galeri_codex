@extends('layouts.admin_tailwind')

@section('title', 'Manajemen Pengguna')

@section('content')
<div x-data="userManager()" x-cloak class="min-h-screen bg-gray-50 dark:bg-slate-900 py-8">
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="text-teal-600 hover:text-teal-700 font-medium">Dashboard</a>
        <i class="fa-solid fa-chevron-right text-xs"></i>
        <span class="text-gray-900 dark:text-white font-medium">Manajemen Pengguna</span>
    </div>

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Manajemen Pengguna</h1>
            <p class="text-gray-600 dark:text-gray-400 text-sm">Kelola akun administrator dan pengguna galeri sekolah</p>
        </div>
        <button @click="openAddModal()" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-lg shadow-md font-semibold transition-all duration-200 hover:shadow-lg">
            <i class="fa-solid fa-user-plus text-lg"></i>
            Tambah Pengguna
        </button>
    </div>

    <!-- Filter Section -->
    <div class="flex flex-col md:flex-row md:items-center gap-4 mb-6">
        <!-- Search Box -->
        <div class="relative flex-1 md:flex-none md:w-80">
            <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
            <input type="text" x-model="searchQuery" placeholder="Cari nama atau email..." 
                   class="w-full h-11 pl-10 pr-4 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 dark:bg-slate-700 dark:text-white text-sm transition-all">
        </div>

        <!-- Role Filter -->
        <select x-model="roleFilter" class="h-11 px-4 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 dark:bg-slate-700 dark:text-white text-sm transition-all appearance-none bg-right pr-10 bg-no-repeat" style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22><polyline points=%226 9 12 15 18 9%22></polyline></svg>'); background-position: right 8px center; background-size: 20px;">
            <option value="all">Semua Role</option>
            <option value="admin">Admin</option>
            <option value="guest">Guest</option>
        </select>

        <!-- Status Filter -->
        <select x-model="statusFilter" class="h-11 px-4 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 dark:bg-slate-700 dark:text-white text-sm transition-all appearance-none bg-right pr-10 bg-no-repeat" style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%236b7280%22 stroke-width=%222%22><polyline points=%226 9 12 15 18 9%22></polyline></svg>'); background-position: right 8px center; background-size: 20px;">
            <option value="all">Semua Status</option>
            <option value="aktif">Aktif</option>
            <option value="tidak_aktif">Tidak Aktif</option>
        </select>

        <!-- Reset Button -->
        <button @click="resetFilters()" x-show="searchQuery || roleFilter !== 'all' || statusFilter !== 'all'" x-transition
                class="h-11 px-4 text-teal-600 hover:text-teal-700 hover:bg-teal-50 rounded-lg transition-all flex items-center gap-2 text-sm font-medium">
            <i class="fa-solid fa-x-circle text-base"></i>
            Reset
        </button>
    </div>

    <!-- Users Table -->
    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gradient-to-r from-teal-600 to-teal-700 text-white sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-4 text-left font-semibold w-20">Foto</th>
                        <th class="px-4 py-4 text-left font-semibold w-44">Nama</th>
                        <th class="px-4 py-4 text-left font-semibold w-56">Email</th>
                        <th class="px-4 py-4 text-left font-semibold w-28">Role</th>
                        <th class="px-4 py-4 text-left font-semibold w-24">Status</th>
                        <th class="px-4 py-4 text-left font-semibold w-32">Terdaftar</th>
                        <th class="px-4 py-4 text-center font-semibold w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                    <template x-for="(user, idx) in filteredUsers" :key="user.id">
                        <tr :class="idx % 2 === 0 ? 'bg-white dark:bg-slate-800' : 'bg-gray-25 dark:bg-slate-700/30'" 
                            class="hover:bg-gray-50 dark:hover:bg-slate-600/50 transition-colors duration-150 align-middle">
                            <!-- Foto -->
                            <td class="px-4 py-4 align-middle">
                                <div x-show="user.photo_path" class="w-11 h-11 rounded-full overflow-hidden border-2 border-white shadow-sm">
                                    <img :src="'/storage/' + user.photo_path" :alt="user.name" class="w-full h-full object-cover">
                                </div>
                                <div x-show="!user.photo_path" :class="getAvatarColor(user.name)" 
                                     class="w-11 h-11 rounded-full flex items-center justify-center text-white font-semibold text-sm border-2 border-white shadow-sm">
                                    <span x-text="getInitials(user.name)"></span>
                                </div>
                            </td>

                            <!-- Nama -->
                            <td class="px-4 py-4 align-middle">
                                <p class="font-medium text-gray-900 dark:text-white truncate" x-text="user.name" :title="user.name"></p>
                            </td>

                            <!-- Email -->
                            <td class="px-4 py-4 align-middle">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-envelope text-gray-400 flex-shrink-0 text-sm"></i>
                                    <span class="text-gray-600 dark:text-gray-300 truncate text-sm" x-text="user.email" :title="user.email"></span>
                                </div>
                            </td>

                            <!-- Role -->
                            <td class="px-4 py-4 align-middle">
                                <span :class="user.role === 'admin' ? 'bg-teal-100 text-teal-700 dark:bg-teal-900/30 dark:text-teal-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300'"
                                      class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium hover:scale-105 transition-transform">
                                    <i :class="user.role === 'admin' ? 'fa-solid fa-shield-check' : 'fa-solid fa-user'" class="text-xs"></i>
                                    <span x-text="user.role === 'admin' ? 'Admin' : 'Guest'"></span>
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-4 align-middle">
                                <span :class="user.status ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300'"
                                      class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium">
                                    <i :class="user.status ? 'fa-solid fa-check-circle' : 'fa-solid fa-x-circle'" class="text-xs"></i>
                                    <span x-text="user.status ? 'Aktif' : 'Tidak Aktif'"></span>
                                </span>
                            </td>

                            <!-- Terdaftar -->
                            <td class="px-4 py-4 align-middle">
                                <div class="flex items-center gap-2 text-gray-600 dark:text-gray-300 text-xs" :title="user.created_at">
                                    <i class="fa-solid fa-calendar flex-shrink-0"></i>
                                    <span x-text="formatDate(user.created_at)"></span>
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="px-4 py-4 align-middle">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button @click="openDetailModal(user)" title="Lihat Detail" 
                                            class="w-9 h-9 flex items-center justify-center text-teal-600 bg-teal-50 hover:bg-teal-100 hover:scale-110 rounded-md transition-all duration-150">
                                        <i class="fa-solid fa-eye text-base"></i>
                                    </button>
                                    <button @click="openEditModal(user)" title="Edit Pengguna"
                                            class="w-9 h-9 flex items-center justify-center text-blue-600 bg-blue-50 hover:bg-blue-100 hover:scale-110 rounded-md transition-all duration-150">
                                        <i class="fa-solid fa-pencil text-base"></i>
                                    </button>
                                    <button @click="toggleUserStatus(user)" title="Aktifkan/Nonaktifkan"
                                            class="w-9 h-9 flex items-center justify-center text-gray-600 bg-gray-50 hover:bg-gray-100 hover:scale-110 rounded-md transition-all duration-150">
                                        <i class="fa-solid fa-power-off text-base"></i>
                                    </button>
                                    <button @click="openDeleteModal(user)" title="Hapus Pengguna"
                                            class="w-9 h-9 flex items-center justify-center text-red-600 bg-red-50 hover:bg-red-100 hover:scale-110 rounded-md transition-all duration-150">
                                        <i class="fa-solid fa-trash text-base"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <template x-if="filteredUsers.length === 0">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <i class="fa-solid fa-users text-6xl text-teal-200 dark:text-teal-900/30 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Belum Ada Pengguna</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">Tambahkan administrator atau pengguna baru untuk mengelola galeri</p>
                <button @click="openAddModal()" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-semibold transition">
                    <i class="fa-solid fa-user-plus"></i>
                    Tambah Pengguna Pertama
                </button>
            </div>
        </template>
    </div>

    <!-- Pagination -->
    <template x-if="filteredUsers.length > 0">
        <div class="mt-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Menampilkan <span x-text="filteredUsers.length"></span> dari <span x-text="users.length"></span> pengguna
            </p>
        </div>
    </template>

    <!-- Toast Notifications -->
    <div class="fixed top-4 right-4 z-50 space-y-2 pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toasts.length > 0" x-transition.opacity.duration-300ms
                 :class="toast.type === 'success' ? 'border-l-4 border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-l-4 border-red-500 bg-red-50 dark:bg-red-900/20'"
                 class="rounded-lg shadow-lg p-4 max-w-md pointer-events-auto">
                <div class="flex items-start gap-3">
                    <i :class="toast.type === 'success' ? 'fa-solid fa-check-circle text-green-600' : 'fa-solid fa-x-circle text-red-600'" class="text-lg flex-shrink-0 mt-0.5"></i>
                    <p :class="toast.type === 'success' ? 'text-green-800 dark:text-green-200' : 'text-red-800 dark:text-red-200'" class="text-sm font-medium" x-text="toast.message"></p>
                </div>
            </div>
        </template>
    </div>

    <!-- Modals -->
    @include('admin.users.modals.add-user')
    @include('admin.users.modals.edit-user')
    @include('admin.users.modals.detail-user')
    @include('admin.users.modals.delete-user')
    @include('admin.users.modals.reset-password')
</div>

@push('scripts')
<script>
function userManager() {
    return {
        users: @json($users->items()),
        searchQuery: '',
        roleFilter: 'all',
        statusFilter: 'all',
        showAddModal: false,
        showEditModal: false,
        showDetailModal: false,
        showDeleteModal: false,
        showResetModal: false,
        confirmDelete: false,
        showPasswordFields: false,
        selectedUser: null,
        toasts: [],
        form: {
            name: '',
            email: '',
            password: '',
            passwordConfirm: '',
            role: 'guest',
            status: true,
            bio: '',
            photo: null,
        },
        errors: {},

        get filteredUsers() {
            return this.users.filter(user => {
                const matchSearch = !this.searchQuery || 
                    user.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    user.email.toLowerCase().includes(this.searchQuery.toLowerCase());
                
                const matchRole = this.roleFilter === 'all' || user.role === this.roleFilter;
                const matchStatus = this.statusFilter === 'all' || 
                    (this.statusFilter === 'aktif' ? user.status : !user.status);
                
                return matchSearch && matchRole && matchStatus;
            });
        },

        openAddModal() {
            this.form = { name: '', email: '', password: '', passwordConfirm: '', role: 'guest', status: true, bio: '', photo: null };
            this.errors = {};
            this.showAddModal = true;
        },

        openEditModal(user) {
            this.selectedUser = JSON.parse(JSON.stringify(user));
            this.form = { ...user, password: '', passwordConfirm: '' };
            this.errors = {};
            this.showPasswordFields = false;
            this.showEditModal = true;
        },

        openDetailModal(user) {
            this.selectedUser = user;
            this.showDetailModal = true;
        },

        openDeleteModal(user) {
            this.selectedUser = user;
            this.confirmDelete = false;
            this.showDeleteModal = true;
        },

        openResetModal(user) {
            this.selectedUser = user;
            this.showResetModal = true;
        },

        closeModal() {
            this.showAddModal = false;
            this.showEditModal = false;
            this.showDetailModal = false;
            this.showDeleteModal = false;
            this.showResetModal = false;
            this.confirmDelete = false;
            this.showPasswordFields = false;
        },

        resetFilters() {
            this.searchQuery = '';
            this.roleFilter = 'all';
            this.statusFilter = 'all';
        },

        getInitials(name) {
            return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
        },

        getAvatarColor(name) {
            const colors = ['bg-teal-500', 'bg-blue-500', 'bg-purple-500', 'bg-pink-500', 'bg-orange-500'];
            let hash = 0;
            for (let i = 0; i < name.length; i++) {
                hash = name.charCodeAt(i) + ((hash << 5) - hash);
            }
            return colors[Math.abs(hash) % colors.length];
        },

        formatDate(date) {
            return new Date(date).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' });
        },

        toggleUserStatus(user) {
            fetch(`/admin/users/${user.id}/toggle-status`, { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } 
            })
                .then(r => r.json())
                .then(data => {
                    user.status = data.status;
                    this.showToast(data.status ? 'Pengguna diaktifkan' : 'Pengguna dinonaktifkan', 'success');
                })
                .catch(() => this.showToast('Gagal mengubah status', 'error'));
        },

        deleteUser() {
            fetch(`/admin/users/${this.selectedUser.id}`, { 
                method: 'DELETE', 
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } 
            })
                .then(r => r.json())
                .then(data => {
                    this.users = this.users.filter(u => u.id !== this.selectedUser.id);
                    this.closeModal();
                    this.showToast('Pengguna berhasil dihapus', 'success');
                })
                .catch(() => this.showToast('Gagal menghapus pengguna', 'error'));
        },

        showToast(message, type = 'success') {
            const id = Date.now();
            this.toasts.push({ id, message, type });
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 3000);
        }
    };
}
</script>
@endpush
@endsection
