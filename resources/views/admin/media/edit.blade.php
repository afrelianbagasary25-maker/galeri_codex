@extends('layouts.admin_tailwind')

@section('title', 'Edit Media')

@section('content')
<div x-data="editMediaData()" x-cloak class="min-h-screen bg-gray-50 dark:bg-slate-900 py-8">
    <div class="max-w-7xl mx-auto px-4">
        
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm mb-6">
            <a href="{{ route('admin.dashboard') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">Home</a>
            <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('admin.media.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary transition-colors">Media</a>
            <i class="fa-solid fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-gray-900 dark:text-white font-medium">Edit</span>
        </div>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Media</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Perbarui informasi dan file media Anda</p>
        </div>

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column: Form (65%) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Current File -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md border border-gray-200 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-file text-primary"></i>File Saat Ini
                    </h3>
                    <div class="flex flex-col sm:flex-row gap-6">
                        <div class="flex-shrink-0">
                            <div class="w-48 h-48 bg-gray-100 dark:bg-slate-700 rounded-lg border-2 border-gray-200 dark:border-slate-600 overflow-hidden flex items-center justify-center">
                                @if($media->tipe === 'foto')
                                    <img src="{{ $media->path_or_url }}" alt="{{ $media->judul }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center">
                                        <i class="fa-solid fa-video text-4xl text-gray-400 dark:text-gray-500 mb-2 block"></i>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Video</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="flex-1 space-y-3">
                            <div>
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Nama File</p>
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ basename($media->path_or_url) }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Tipe</p>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $media->tipe === 'foto' ? 'bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300' : 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300' }}">
                                    {{ strtoupper($media->tipe) }}
                                </span>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Ukuran</p>
                                <p class="text-sm text-gray-700 dark:text-gray-300">{{ number_format($media->ukuran_file / 1024, 0) }} KB</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Tanggal Upload</p>
                                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $media->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Replace File Section -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md border border-gray-200 dark:border-slate-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-arrow-rotate-right text-primary"></i>Ganti File
                        </h3>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" x-model="showReplace" class="w-4 h-4 rounded">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Ganti file</span>
                        </label>
                    </div>

                    <template x-if="showReplace">
                        <div class="space-y-4">
                            <div class="border-2 border-dashed rounded-lg p-8 text-center cursor-pointer transition-all"
                                 :class="dragover ? 'border-primary bg-primary/5' : 'border-gray-300 dark:border-slate-600'"
                                 @dragover.prevent="dragover = true"
                                 @dragleave.prevent="dragover = false"
                                 @drop.prevent="handleDrop"
                                 @click="$refs.fileInput.click()">
                                <i class="fa-solid fa-cloud-arrow-up text-5xl text-primary mb-3 block" :class="dragover ? 'scale-110' : 'scale-100'" style="transition: transform 0.3s;"></i>
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Drag & drop atau klik untuk memilih</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">JPG, PNG, MP4, AVI • Maks 20MB</p>
                                <button type="button" class="px-5 py-2 border-2 border-primary text-primary rounded-lg font-medium hover:bg-primary hover:text-white transition-all">
                                    <i class="fa-solid fa-folder-open mr-2"></i>Browse
                                </button>
                            </div>
                            <input type="file" x-ref="fileInput" @change="handleFileSelect" accept="image/*,video/*" class="hidden">
                            <template x-if="error">
                                <div class="p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-sm text-red-700 dark:text-red-300 flex items-start gap-2">
                                    <i class="fa-solid fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                                    <span x-text="error"></span>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Form Fields -->
                <form @submit.prevent="submitForm" class="bg-white dark:bg-slate-800 rounded-lg shadow-md border border-gray-200 dark:border-slate-700 p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <!-- Judul -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Judul Media <span class="text-red-500">*</span></label>
                        <input type="text" x-model="form.judul" @blur="validateField('judul')" placeholder="Masukkan judul" 
                               class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white dark:border-slate-600 transition-all"
                               :class="errors.judul ? 'border-red-500 bg-red-50 dark:bg-red-900/20' : 'border-gray-300'">
                        <template x-if="errors.judul">
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-text="errors.judul"></p>
                        </template>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Deskripsi <span class="text-xs text-gray-500">(opsional)</span></label>
                        <textarea x-model="form.deskripsi" placeholder="Tambahkan deskripsi..." rows="5"
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white resize-none transition-all"></textarea>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            <i class="fa-solid fa-folder mr-2 text-primary"></i>Kategori <span class="text-red-500">*</span>
                        </label>
                        @if($kategoris->isEmpty())
                            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 p-4 rounded-lg mb-4">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-triangle-exclamation text-yellow-600 dark:text-yellow-500"></i>
                                    <p class="text-sm text-yellow-700 dark:text-yellow-300">
                                        Belum ada kategori tersedia. 
                                        <a href="{{ route('admin.categories.index') }}" class="font-medium underline hover:no-underline">
                                            Buat kategori terlebih dahulu
                                        </a>
                                    </p>
                                </div>
                            </div>
                        @else
                            <div class="relative">
                                <select x-model="form.kategori_id" required
                                    class="w-full px-4 py-3 pr-10 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white appearance-none transition-all">
                                    <option value="" disabled {{ !old('kategori_id', $media->kategori_id ?? null) ? 'selected' : '' }}>
                                        Pilih Kategori
                                    </option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" 
                                            {{ old('kategori_id', $media->kategori_id ?? '') == $kategori->id ? 'selected' : '' }}>
                                            <i class="fa-solid fa-folder mr-1"></i>{{ $kategori->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                        @endif
                        @error('kategori_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tags -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Tags</label>
                        <div class="flex gap-2 mb-2 flex-wrap">
                            <template x-for="tag in form.tags" :key="tag">
                                <span class="inline-flex items-center gap-2 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-medium">
                                    <span x-text="tag"></span>
                                    <button type="button" @click="form.tags = form.tags.filter(t => t !== tag)" class="hover:text-primary-dark">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </span>
                            </template>
                        </div>
                        <div class="flex gap-2">
                            <input type="text" x-model="tagInput" @keydown.enter="addTag" placeholder="Tambah tag..." 
                                   class="flex-1 px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all">
                            <button type="button" @click="addTag" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-lg font-medium transition-all">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Visibility -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">Visibilitas</label>
                        <div class="flex gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" x-model="form.visibility" value="public" class="w-4 h-4">
                                <span class="text-sm text-gray-700 dark:text-gray-300">Public</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" x-model="form.visibility" value="private" class="w-4 h-4">
                                <span class="text-sm text-gray-700 dark:text-gray-300">Private</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Right Column: Preview & Info (35%) -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- New File Preview -->
                <template x-if="showReplace && newFile">
                    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md border border-gray-200 dark:border-slate-700 p-5">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-eye text-primary"></i>Preview File Baru
                        </h4>
                        <div class="aspect-video bg-gray-100 dark:bg-slate-700 rounded-lg overflow-hidden mb-3 flex items-center justify-center">
                            <template x-if="newFile.type.startsWith('image/')">
                                <img :src="newFile.preview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!newFile.type.startsWith('image/')">
                                <i class="fa-solid fa-video text-3xl text-gray-400 dark:text-gray-500"></i>
                            </template>
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mb-2"><span class="font-medium">Nama:</span> <span x-text="newFile.name" class="truncate block"></span></p>
                        <p class="text-xs text-gray-600 dark:text-gray-400"><span class="font-medium">Ukuran:</span> <span x-text="`${(newFile.size / 1024 / 1024).toFixed(2)}MB`"></span></p>
                    </div>
                </template>

                <!-- Info -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md border border-gray-200 dark:border-slate-700 p-5">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-circle-info text-primary"></i>Informasi
                    </h4>
                    <div class="space-y-2 text-sm">
                        <p class="text-gray-600 dark:text-gray-400"><span class="font-medium text-gray-700 dark:text-gray-300">Kategori:</span> {{ $media->kategori->nama ?? 'Tidak ada' }}</p>
                        <p class="text-gray-600 dark:text-gray-400"><span class="font-medium text-gray-700 dark:text-gray-300">Dibuat:</span> {{ $media->created_at->format('d M Y') }}</p>
                        <p class="text-gray-600 dark:text-gray-400"><span class="font-medium text-gray-700 dark:text-gray-300">Diperbarui:</span> {{ $media->updated_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-col md:flex-row gap-3 md:justify-between">
            <button type="button" @click="showDeleteModal = true" class="inline-flex items-center justify-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-all duration-200 order-2 md:order-1">
                <i class="fa-solid fa-trash mr-2"></i>Hapus Media
            </button>
            <div class="flex flex-col md:flex-row gap-3 order-1 md:order-2">
                <a href="{{ route('admin.media.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 font-semibold rounded-lg transition-all duration-200">
                    <i class="fa-solid fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit" @click="submitForm" :disabled="isSubmitting" form="mediaForm" class="inline-flex items-center justify-center px-8 py-3 bg-primary hover:bg-primary-dark text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    <template x-if="!isSubmitting">
                        <span><i class="fa-solid fa-save mr-2"></i>Simpan Perubahan</span>
                    </template>
                    <template x-if="isSubmitting">
                        <span><i class="fa-solid fa-spinner animate-spin mr-2"></i>Menyimpan...</span>
                    </template>
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <template x-if="showDeleteModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-md w-full p-8 text-center">
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-triangle-exclamation text-3xl text-red-600"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Hapus Media</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6 text-sm">Apakah Anda yakin ingin menghapus media ini? Tindakan ini tidak dapat dibatalkan.</p>
                <label class="flex items-center gap-2 mb-6 cursor-pointer justify-center">
                    <input type="checkbox" x-model="confirmDelete" class="w-4 h-4 rounded">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Saya mengerti konsekuensinya</span>
                </label>
                <div class="flex gap-3">
                    <button type="button" @click="showDeleteModal = false" class="flex-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium transition-colors">Batal</button>
                    <button type="button" @click="deleteMedia" :disabled="!confirmDelete" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-50 text-white rounded-lg font-medium transition-colors">Hapus Permanen</button>
                </div>
            </div>
        </div>
    </template>
</div>

@push('scripts')
<script>
function editMediaData() {
    return {
        showReplace: false,
        dragover: false,
        newFile: null,
        error: '',
        tagInput: '',
        showDeleteModal: false,
        confirmDelete: false,
        isSubmitting: false,
        form: {
            judul: '{{ $media->judul }}',
            deskripsi: '{{ $media->deskripsi }}',
            kategori_id: '{{ $media->kategori_id ?? '' }}',
            tags: {{ json_encode($media->tags ?? []) }},
            visibility: '{{ $media->visibility ?? 'public' }}'
        },
        errors: {},
        
        handleDrop(e) {
            this.dragover = false;
            this.handleFileSelect({ target: { files: e.dataTransfer.files } });
        },
        
        handleFileSelect(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            if (!file.type.match(/^(image|video)\//)) {
                this.error = 'Format file tidak didukung';
                return;
            }
            if (file.size > 20 * 1024 * 1024) {
                this.error = 'Ukuran file melebihi 20MB';
                return;
            }
            
            this.error = '';
            this.newFile = {
                name: file.name,
                size: file.size,
                type: file.type,
                preview: URL.createObjectURL(file),
                file: file
            };
        },
        
        addTag() {
            if (this.tagInput.trim() && !this.form.tags.includes(this.tagInput.trim())) {
                this.form.tags.push(this.tagInput.trim());
                this.tagInput = '';
            }
        },
        
        validateField(field) {
            if (field === 'judul' && !this.form.judul.trim()) {
                this.errors.judul = 'Judul tidak boleh kosong';
            } else {
                delete this.errors.judul;
            }
        },
        
        async submitForm() {
            this.validateField('judul');
            if (Object.keys(this.errors).length > 0) return;
            
            this.isSubmitting = true;
            const formData = new FormData();
            formData.append('_token', document.querySelector('input[name="_token"]').value);
            formData.append('_method', 'PUT');
            formData.append('judul', this.form.judul);
            formData.append('deskripsi', this.form.deskripsi);
            formData.append('kategori_id', this.form.kategori_id);
            formData.append('tags', JSON.stringify(this.form.tags));
            formData.append('visibility', this.form.visibility);
            if (this.newFile) formData.append('file', this.newFile.file);
            
            try {
                const response = await fetch('{{ route('admin.media.update', $media->id) }}', {
                    method: 'POST',
                    body: formData
                });
                if (response.ok) {
                    window.location.href = '{{ route('admin.media.index') }}';
                }
            } catch (err) {
                this.error = 'Gagal menyimpan perubahan';
            } finally {
                this.isSubmitting = false;
            }
        },
        
        async deleteMedia() {
            if (!this.confirmDelete) return;
            try {
                const response = await fetch('{{ route('admin.media.destroy', $media->id) }}', {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value }
                });
                if (response.ok) {
                    window.location.href = '{{ route('admin.media.index') }}';
                }
            } catch (err) {
                this.error = 'Gagal menghapus media';
            }
        }
    };
}
</script>
@endpush
@endsection
