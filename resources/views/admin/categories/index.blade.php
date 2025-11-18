@extends('layouts.admin_tailwind')

@section('content')
<div class="space-y-6" x-data="categoryManager()" x-cloak>
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Kategori Galeri</h1>
        <button @click="openModal()" class="inline-flex items-center justify-center px-5 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg shadow-md transition-all">
            <i class="fa-solid fa-plus mr-2"></i>
            Tambah Kategori
        </button>
    </div>

    <!-- Search -->
    <div class="relative w-full sm:w-80">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
        <input type="text" x-model="searchQuery" @input="filterCategories()" placeholder="Cari kategori..." 
               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition-all">
    </div>

    <!-- Table (Desktop) -->
    <div class="hidden md:block bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 overflow-hidden">
        <table class="w-full">
            <thead class="bg-teal-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Nama Kategori</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Deskripsi</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Jumlah Media</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-slate-700">
                <template x-for="(cat, idx) in filteredCategories" :key="cat.id">
                    <tr :class="idx % 2 === 0 ? 'bg-white dark:bg-slate-800' : 'bg-gray-50 dark:bg-slate-700/50'" class="hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white" x-text="cat.name"></td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400 line-clamp-2" x-text="cat.description"></td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-xs font-semibold">
                                <i class="fa-solid fa-image text-xs"></i>
                                <span x-text="cat.media_count ?? 0"></span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span :class="cat.status === 'aktif' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400'" 
                                  class="inline-flex px-3 py-1 rounded-full text-xs font-semibold">
                                <span x-text="cat.status === 'aktif' ? 'Aktif' : 'Tidak Aktif'"></span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex items-center gap-2">
                                <button @click="editCategory(cat)" class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 dark:hover:bg-blue-900/40 rounded transition-all" title="Edit">
                                    <i class="fa-solid fa-pencil text-sm"></i>
                                </button>
                                <button @click="openDeleteModal(cat)" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 dark:hover:bg-red-900/40 rounded transition-all" title="Hapus">
                                    <i class="fa-solid fa-trash text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>

        <!-- Empty State -->
        <template x-if="filteredCategories.length === 0">
            <div class="p-12 text-center">
                <i class="fa-solid fa-folder text-6xl text-teal-200 dark:text-teal-900/30 mb-4 block"></i>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Belum Ada Kategori</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">Mulai dengan membuat kategori pertama</p>
                <button @click="openModal()" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-all">
                    <i class="fa-solid fa-plus"></i>
                    Buat Kategori Pertama
                </button>
            </div>
        </template>
    </div>

    <!-- Cards (Mobile) -->
    <div class="md:hidden space-y-3">
        <template x-for="cat in filteredCategories" :key="cat.id">
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-4 space-y-3">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white" x-text="cat.name"></h3>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1" x-text="cat.description"></p>
                    </div>
                    <span :class="cat.status === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" class="px-2 py-1 rounded text-xs font-semibold">
                        <span x-text="cat.status === 'aktif' ? 'Aktif' : 'Tidak Aktif'"></span>
                    </span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600 dark:text-gray-400"><i class="fa-solid fa-image mr-1"></i><span x-text="cat.media_count ?? 0"></span> Media</span>
                    <div class="flex gap-2">
                        <button @click="editCategory(cat)" class="px-3 py-1 text-blue-600 bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/20 rounded text-xs font-medium transition-all">Edit</button>
                        <button @click="openDeleteModal(cat)" class="px-3 py-1 text-red-600 bg-red-50 hover:bg-red-100 dark:bg-red-900/20 rounded text-xs font-medium transition-all">Hapus</button>
                    </div>
                </div>
            </div>
        </template>

        <!-- Empty State Mobile -->
        <template x-if="filteredCategories.length === 0">
            <div class="text-center py-12">
                <i class="fa-solid fa-folder text-5xl text-teal-200 dark:text-teal-900/30 mb-3 block"></i>
                <p class="text-gray-600 dark:text-gray-400 mb-4">Belum ada kategori</p>
                <button @click="openModal()" class="w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg transition-all">
                    Buat Kategori
                </button>
            </div>
        </template>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center items-center gap-2 mt-6">
        {{ $categories->links('pagination::tailwind') }}
    </div>

    <!-- Modal: Add/Edit -->
    <template x-if="showModal">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                <!-- Header -->
                <div class="bg-teal-50 dark:bg-teal-900/20 px-6 py-4 border-b border-teal-200 dark:border-teal-800 flex justify-between items-center sticky top-0">
                    <h2 class="text-xl font-semibold text-teal-700 dark:text-teal-300" x-text="editingId ? 'Edit Kategori' : 'Tambah Kategori Baru'"></h2>
                    <button @click="closeModal()" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white text-2xl">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Nama Kategori <span class="text-red-500">*</span>
                        </label>
                        <input type="text" x-model="form.name" placeholder="Masukkan nama kategori" 
                               class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition-all"
                               :class="errors.name ? 'border-red-500 bg-red-50 dark:bg-red-900/20' : ''">
                        <template x-if="errors.name">
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-text="errors.name"></p>
                        </template>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Deskripsi <span class="text-gray-500 text-xs font-normal">(opsional)</span>
                        </label>
                        <textarea x-model="form.description" placeholder="Deskripsi singkat kategori" rows="4"
                                  class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent dark:bg-slate-700 dark:text-white resize-vertical transition-all"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">Status</label>
                        <div class="flex items-center gap-3">
                            <button @click="form.status = form.status === 'aktif' ? 'tidak_aktif' : 'aktif'" 
                                    :class="form.status === 'aktif' ? 'bg-teal-500' : 'bg-gray-300'" 
                                    class="relative inline-flex h-8 w-14 items-center rounded-full transition-colors">
                                <span :class="form.status === 'aktif' ? 'translate-x-7' : 'translate-x-1'" class="inline-block h-6 w-6 transform rounded-full bg-white transition-transform"></span>
                            </button>
                            <span class="text-sm text-gray-700 dark:text-gray-300" x-text="form.status === 'aktif' ? 'Aktif' : 'Tidak Aktif'"></span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 dark:bg-slate-700/50 px-6 py-4 border-t border-gray-200 dark:border-slate-700 flex flex-col sm:flex-row justify-end gap-3 sticky bottom-0">
                    <button @click="closeModal()" class="px-6 py-2.5 bg-white dark:bg-slate-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-slate-600 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-slate-700 transition-all">
                        Batal
                    </button>
                    <button @click="saveCategory()" :disabled="saving" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-semibold transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                        <template x-if="!saving">
                            <span>Simpan</span>
                        </template>
                        <template x-if="saving">
                            <i class="fa-solid fa-spinner animate-spin"></i>
                            <span>Menyimpan...</span>
                        </template>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Modal: Delete Confirmation -->
    <template x-if="showDeleteModal">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-md w-full p-6 text-center">
                <i class="fa-solid fa-triangle-exclamation text-5xl text-red-500 mx-auto mb-4 block"></i>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Hapus Kategori</h2>
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-6">
                    Apakah Anda yakin ingin menghapus kategori <strong x-text="selectedCategory?.name"></strong>?
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button @click="showDeleteModal = false" class="px-6 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white rounded-lg font-medium hover:bg-gray-300 dark:hover:bg-gray-600 transition-all">
                        Batal
                    </button>
                    <button @click="deleteCategory()" :disabled="deleting" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-all disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                        <template x-if="!deleting">
                            <span>Hapus</span>
                        </template>
                        <template x-if="deleting">
                            <i class="fa-solid fa-spinner animate-spin"></i>
                            <span>Menghapus...</span>
                        </template>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <!-- Toast -->
    <template x-if="toast.show">
        <div :class="toast.type === 'success' ? 'bg-green-500' : 'bg-red-500'" class="fixed top-4 right-4 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 z-[60] animate-slide-down">
            <i :class="toast.type === 'success' ? 'fa-solid fa-check-circle' : 'fa-solid fa-exclamation-circle'"></i>
            <span x-text="toast.message"></span>
        </div>
    </template>
</div>

@push('scripts')
<script>
function categoryManager() {
    return {
        categories: @json($categories->items()).map(cat => ({
            id: cat.id,
            name: cat.nama,
            description: cat.deskripsi,
            media_count: cat.media_count || 0,
            status: cat.status === 'aktif' || cat.status === true ? 'aktif' : 'tidak_aktif',
            created_at: cat.created_at,
            updated_at: cat.updated_at,
        })),
        filteredCategories: [],
        searchQuery: '',
        currentPage: 1,
        itemsPerPage: 5,
        showModal: false,
        showDeleteModal: false,
        selectedCategory: null,
        editingId: null,
        form: { name: '', description: '', status: 'aktif' },
        errors: {},
        saving: false,
        deleting: false,
        toast: { show: false, message: '', type: 'success' },

        get totalPages() {
            return Math.ceil(this.filteredCategories.length / this.itemsPerPage);
        },

        init() {
            this.filterCategories();
        },

        filterCategories() {
            let result = this.categories;
            if (this.searchQuery) {
                result = result.filter(c => c.name.toLowerCase().includes(this.searchQuery.toLowerCase()));
            }
            this.filteredCategories = result;
            this.currentPage = 1;
        },

        openModal() {
            this.form = { name: '', description: '', status: 'aktif' };
            this.errors = {};
            this.editingId = null;
            this.showModal = true;
        },

        editCategory(cat) {
            this.editingId = cat.id;
            this.form = { ...cat };
            this.errors = {};
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
            this.form = { name: '', description: '', status: 'aktif' };
            this.errors = {};
        },

        saveCategory() {
            this.errors = {};
            if (!this.form.name.trim()) {
                this.errors.name = 'Nama kategori tidak boleh kosong';
                return;
            }
            this.saving = true;
            const baseUrl = '{{ route('admin.categories.index') }}';
            const url = this.editingId ? `${baseUrl}/${this.editingId}` : baseUrl;
            const method = this.editingId ? 'PUT' : 'POST';
            
            // Get CSRF token dengan error handling
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.content : '';
            
            if (!csrfToken) {
                this.showToast('CSRF token tidak ditemukan', 'error');
                this.saving = false;
                return;
            }
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 detik timeout
            
            fetch(url, {
                method: method,
                signal: controller.signal,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    name: this.form.name,
                    description: this.form.description,
                    status: this.form.status,
                })
            })
            .then(res => {
                clearTimeout(timeoutId);
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    this.showToast(data.message, 'success');
                    this.closeModal();
                    // Reload halaman untuk update pagination
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    this.showToast(data.message || 'Terjadi kesalahan', 'error');
                }
            })
            .catch(err => {
                clearTimeout(timeoutId);
                console.error(err);
                if (err.name === 'AbortError') {
                    this.showToast('Request timeout - server tidak merespons', 'error');
                } else {
                    this.showToast('Terjadi kesalahan: ' + err.message, 'error');
                }
            })
            .finally(() => {
                this.saving = false;
            });
        },

        openDeleteModal(cat) {
            this.selectedCategory = cat;
            this.showDeleteModal = true;
        },

        deleteCategory() {
            this.deleting = true;
            const baseUrl = '{{ route('admin.categories.index') }}';
            const url = `${baseUrl}/${this.selectedCategory.id}`;
            
            // Get CSRF token dengan error handling
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.content : '';
            
            if (!csrfToken) {
                this.showToast('CSRF token tidak ditemukan', 'error');
                this.deleting = false;
                return;
            }
            
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), 10000); // 10 detik timeout
            
            fetch(url, {
                method: 'DELETE',
                signal: controller.signal,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                }
            })
            .then(res => {
                clearTimeout(timeoutId);
                if (!res.ok) {
                    throw new Error(`HTTP error! status: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    this.showToast(data.message, 'success');
                    this.showDeleteModal = false;
                    // Reload halaman untuk update pagination
                    setTimeout(() => window.location.reload(), 500);
                } else {
                    this.showToast(data.message || 'Terjadi kesalahan', 'error');
                }
            })
            .catch(err => {
                clearTimeout(timeoutId);
                console.error(err);
                if (err.name === 'AbortError') {
                    this.showToast('Request timeout - server tidak merespons', 'error');
                } else {
                    this.showToast('Terjadi kesalahan: ' + err.message, 'error');
                }
            })
            .finally(() => {
                this.deleting = false;
            });
        },

        prevPage() {
            if (this.currentPage > 1) this.currentPage--;
        },

        nextPage() {
            if (this.currentPage < this.totalPages) this.currentPage++;
        },

        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3000);
        }
    };
}
</script>
@endpush
@endsection
