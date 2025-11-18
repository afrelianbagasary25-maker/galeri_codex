@extends('layouts.admin_tailwind')

@section('title', 'Tambah Media')

@section('content')
<div x-data="mediaUploadData()" x-cloak class="space-y-6">

    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Tambah Media Baru</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Unggah foto atau video untuk galeri sekolah Anda</p>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
        
        <!-- Left Column: Upload & Form (60-65%) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Drag & Drop Upload Area -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-md border-2 border-dashed transition-all"
                 :class="dragover ? 'border-primary bg-primary/5' : 'border-gray-300 dark:border-slate-600'"
                 @dragover="handleDragOver"
                 @dragleave="handleDragLeave"
                 @drop="handleDrop">
                
                <div class="p-8 sm:p-12 text-center min-h-[300px] flex flex-col items-center justify-center cursor-pointer"
                     @click="$refs.fileInput.click()">
                    
                    <!-- Icon with Animation -->
                    <div class="mb-4">
                        <i class="fa-solid fa-cloud-arrow-up text-6xl sm:text-7xl text-primary" 
                           :class="dragover ? 'scale-110' : 'scale-100'"
                           style="transition: transform 0.3s ease;"></i>
                    </div>
                    
                    <!-- Main Text -->
                    <h3 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white mb-2">
                        Drag & drop file di sini atau klik untuk memilih
                    </h3>
                    
                    <!-- Subtext -->
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                        JPG, PNG, GIF, SVG, MP4, AVI, MOV • Maks 20MB per file
                    </p>
                    
                    <!-- Browse Button -->
                    <button type="button" 
                            class="px-6 py-2.5 border-2 border-primary text-primary hover:bg-primary hover:text-white rounded-lg font-semibold transition-all duration-200">
                        <i class="fa-solid fa-folder-open mr-2"></i>
                        Pilih File
                    </button>
                </div>
                
                <!-- Hidden File Input -->
                <input type="file" 
                       x-ref="fileInput"
                       @change="handleFileInput"
                       accept="image/*,video/*"
                       multiple
                       class="hidden">
            </div>

            <!-- Validation Error -->
            <template x-if="validationErrors.files">
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg flex items-start gap-3">
                    <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="text-sm font-medium text-red-800 dark:text-red-300" x-text="validationErrors.files"></p>
                    </div>
                </div>
            </template>

            <!-- Form Fields -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-md border border-gray-200 dark:border-slate-700 p-6 space-y-5">
                
                <!-- Info Alert -->
                <div class="p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg flex items-start gap-2">
                    <i class="fa-solid fa-circle-info text-blue-500 mt-0.5 flex-shrink-0"></i>
                    <p class="text-xs text-blue-700 dark:text-blue-300">
                        <span class="font-medium">💡 Tip:</span> Isi judul dan deskripsi untuk setiap file di bagian <strong>Preview</strong> (kanan). Field di bawah adalah untuk metadata yang berlaku untuk semua file.
                    </p>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                        <i class="fa-solid fa-folder mr-2 text-primary"></i>
                        Kategori <span class="text-red-500">*</span>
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
                                <option value="" disabled {{ !old('kategori_id') ? 'selected' : '' }}>
                                    Pilih Kategori
                                </option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" 
                                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama }}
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
                    <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                        <i class="fa-solid fa-tags mr-2 text-primary"></i>
                        Tags
                    </label>
                    <div class="flex gap-2 mb-2 flex-wrap">
                        <template x-for="tag in tags" :key="tag">
                            <span class="inline-flex items-center gap-2 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm font-medium">
                                <span x-text="tag"></span>
                                <button type="button" @click="removeTag(tag)" class="hover:text-primary-dark">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </span>
                        </template>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" 
                               x-model="tagInput"
                               @keydown.enter="addTag"
                               placeholder="Tambah tag dan tekan Enter"
                               class="flex-1 px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all">
                        <button type="button" 
                                @click="addTag"
                                class="px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-lg font-medium transition-all">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>

                <!-- Visibility -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">
                        <i class="fa-solid fa-eye mr-2 text-primary"></i>
                        Visibilitas
                    </label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" x-model="visibility" value="public" class="w-4 h-4">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Public</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" x-model="visibility" value="private" class="w-4 h-4">
                            <span class="text-sm text-gray-700 dark:text-gray-300">Private</span>
                        </label>
                    </div>
                </div>

                <!-- Event Date -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                        <i class="fa-solid fa-calendar mr-2 text-primary"></i>
                        Tanggal Kejadian
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">(opsional)</span>
                    </label>
                    <input type="date" 
                           x-model="eventDate"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all">
                </div>

                <!-- Photographer -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                        <i class="fa-solid fa-camera mr-2 text-primary"></i>
                        Fotografer/Kredit
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">(opsional)</span>
                    </label>
                    <input type="text" 
                           x-model="photographer"
                           placeholder="Nama fotografer atau sumber"
                           class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-slate-700 dark:text-white transition-all">
                </div>
            </div>

            <!-- Validation Errors -->
            <template x-if="Object.keys(validationErrors).length > 0">
                <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5 flex-shrink-0"></i>
                        <div class="flex-1">
                            <p class="font-medium text-red-800 dark:text-red-300 mb-2">Perbaiki error berikut:</p>
                            <ul class="space-y-1 text-sm text-red-700 dark:text-red-400">
                                <template x-for="(error, key) in validationErrors" :key="key">
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-check text-red-500"></i>
                                        <span x-text="error"></span>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <button type="button" 
                        @click="submitForm"
                        :disabled="uploading || files.length === 0"
                        class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-primary hover:bg-primary-dark text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    <template x-if="!uploading">
                        <span>
                            <i class="fa-solid fa-upload mr-2"></i>
                            Upload Media
                        </span>
                    </template>
                    <template x-if="uploading">
                        <span>
                            <i class="fa-solid fa-spinner animate-spin mr-2"></i>
                            Mengupload... <span x-text="`${uploadProgress}%`" class="ml-1"></span>
                        </span>
                    </template>
                </button>
                <a href="{{ route('admin.media.index') }}" 
                   class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 font-semibold rounded-lg transition-all duration-200">
                    <i class="fa-solid fa-arrow-left mr-2"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Right Column: Preview & Tips (35-40%) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Preview Card -->
            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-md border border-gray-200 dark:border-slate-700 p-6 sticky top-24">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        <i class="fa-solid fa-image mr-2 text-primary"></i>
                        Preview
                    </h3>
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-slate-700 px-3 py-1 rounded-full">
                        <span x-text="files.length"></span> file
                    </span>
                </div>

                <!-- File List -->
                <div class="space-y-3 max-h-[500px] overflow-y-auto">
                    <template x-if="files.length === 0">
                        <div class="text-center py-8">
                            <i class="fa-solid fa-inbox text-4xl text-gray-300 dark:text-gray-600 mb-2 block"></i>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada file yang dipilih</p>
                        </div>
                    </template>

                    <template x-for="fileItem in files" :key="fileItem.id">
                        <div class="bg-gray-50 dark:bg-slate-700/50 border border-gray-200 dark:border-slate-600 rounded-lg overflow-hidden group">
                            <!-- Thumbnail -->
                            <div class="relative aspect-video bg-gray-200 dark:bg-slate-600 overflow-hidden">
                                <template x-if="fileItem.file.type.startsWith('image/')">
                                    <img :src="fileItem.preview" :alt="fileItem.file.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!fileItem.file.type.startsWith('image/')">
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fa-solid fa-video text-3xl text-gray-400 dark:text-gray-500"></i>
                                    </div>
                                </template>

                                <!-- Remove Button -->
                                <button type="button"
                                        @click="removeFile(fileItem.id)"
                                        class="absolute top-2 right-2 w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>

                                <!-- Status Badge -->
                                <template x-if="fileItem.status !== 'pending'">
                                    <div class="absolute inset-0 flex items-center justify-center"
                                         :class="fileItem.status === 'success' ? 'bg-green-500/20' : 'bg-red-500/20'">
                                        <i :class="fileItem.status === 'success' ? 'fa-solid fa-circle-check text-green-500' : 'fa-solid fa-circle-xmark text-red-500'"
                                           class="text-3xl"></i>
                                    </div>
                                </template>
                            </div>

                            <!-- File Info -->
                            <div class="p-3 space-y-2">
                                <p class="text-xs font-medium text-gray-900 dark:text-white truncate" :title="fileItem.file.name" x-text="fileItem.file.name"></p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <span x-text="`${(fileItem.file.size / 1024 / 1024).toFixed(2)}MB`"></span>
                                </p>

                                <!-- Title Input per File -->
                                <input type="text" 
                                       x-model="fileItem.title"
                                       placeholder="Judul untuk file ini"
                                       class="w-full px-2 py-1 text-xs border border-gray-300 dark:border-slate-600 rounded bg-white dark:bg-slate-600 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-1 focus:ring-primary focus:border-transparent transition-all">

                                <!-- Description Input per File -->
                                <textarea x-model="fileItem.description"
                                          placeholder="Deskripsi untuk file ini"
                                          rows="2"
                                          class="w-full px-2 py-1 text-xs border border-gray-300 dark:border-slate-600 rounded bg-white dark:bg-slate-600 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:ring-1 focus:ring-primary focus:border-transparent resize-none transition-all"></textarea>

                                <!-- Progress Bar -->
                                <template x-if="fileItem.progress > 0 && fileItem.status === 'pending'">
                                    <div class="mt-2 bg-gray-200 dark:bg-slate-600 rounded-full h-1 overflow-hidden">
                                        <div class="bg-gradient-to-r from-primary to-primary-dark h-full transition-all duration-300"
                                             :style="`width: ${fileItem.progress}%`"></div>
                                    </div>
                                </template>

                                <!-- Error Message -->
                                <template x-if="fileItem.error">
                                    <p class="text-xs text-red-600 dark:text-red-400 mt-1" x-text="fileItem.error"></p>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Total Size -->
                <template x-if="files.length > 0">
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-slate-600">
                        <p class="text-xs text-gray-600 dark:text-gray-400">
                            Total: <span class="font-semibold" x-text="`${(totalSize / 1024 / 1024).toFixed(2)}MB`"></span>
                        </p>
                    </div>
                </template>
            </div>

            <!-- Tips Card -->
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-5">
                <h4 class="font-semibold text-blue-900 dark:text-blue-300 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-lightbulb"></i>
                    Tips Upload
                </h4>
                <ul class="space-y-2 text-sm text-blue-800 dark:text-blue-200">
                    <li class="flex gap-2">
                        <i class="fa-solid fa-check text-green-500 flex-shrink-0 mt-0.5"></i>
                        <span>Gunakan foto dengan resolusi minimal 1920x1080</span>
                    </li>
                    <li class="flex gap-2">
                        <i class="fa-solid fa-check text-green-500 flex-shrink-0 mt-0.5"></i>
                        <span>Hindari foto yang blur atau gelap</span>
                    </li>
                    <li class="flex gap-2">
                        <i class="fa-solid fa-check text-green-500 flex-shrink-0 mt-0.5"></i>
                        <span>Beri nama file yang deskriptif</span>
                    </li>
                    <li class="flex gap-2">
                        <i class="fa-solid fa-check text-green-500 flex-shrink-0 mt-0.5"></i>
                        <span>Maksimal 20MB per file</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <template x-if="showSuccessModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-8 text-center animate-in fade-in zoom-in duration-300">
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-circle-check text-4xl text-green-500"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Berhasil!</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6" x-text="successMessage"></p>
                <p class="text-sm text-gray-500 dark:text-gray-500">Mengalihkan ke daftar media...</p>
            </div>
        </div>
    </template>
</div>

@push('scripts')
<script>
function mediaUploadData() {
    return {
        files: [],
        dragover: false,
        uploading: false,
        uploadProgress: 0,
        form: {
            kategori_id: '',
        },
        tags: [],
        tagInput: '',
        visibility: 'public',
        eventDate: '',
        photographer: '',
        showSuccessModal: false,
        successMessage: '',
        validationErrors: {},
        totalSize: 0,
        maxSize: 20 * 1024 * 1024,
        
        init() {
            this.loadDraft();
            setInterval(() => this.saveDraft(), 5000);
        },
        
        loadDraft() {
            const draft = localStorage.getItem('mediaDraft');
            if (draft) {
                try {
                    const data = JSON.parse(draft);
                    this.form.kategori_id = data.kategori_id || '';
                    this.tags = data.tags || [];
                    this.visibility = data.visibility || 'public';
                    this.eventDate = data.eventDate || '';
                    this.photographer = data.photographer || '';
                } catch (e) {
                    console.error('Error loading draft:', e);
                }
            }
        },
        
        saveDraft() {
            const draft = {
                kategori_id: this.form.kategori_id,
                tags: this.tags,
                visibility: this.visibility,
                eventDate: this.eventDate,
                photographer: this.photographer
            };
            localStorage.setItem('mediaDraft', JSON.stringify(draft));
        },
        
        handleDragOver(e) {
            e.preventDefault();
            this.dragover = true;
        },
        
        handleDragLeave() {
            this.dragover = false;
        },
        
        handleDrop(e) {
            e.preventDefault();
            this.dragover = false;
            this.handleFiles(e.dataTransfer.files);
        },
        
        handleFileInput(e) {
            this.handleFiles(e.target.files);
        },
        
        handleFiles(fileList) {
            const newFiles = Array.from(fileList);
            const errors = [];
            
            newFiles.forEach(file => {
                if (!file.type.match(/^(image|video)\//)) {
                    errors.push(`${file.name}: Format tidak didukung`);
                    return;
                }
                
                if (file.size > this.maxSize) {
                    errors.push(`${file.name}: Melebihi 20MB`);
                    return;
                }
                
                this.files.push({
                    file: file,
                    id: Date.now() + Math.random(),
                    title: '',
                    description: '',
                    preview: URL.createObjectURL(file),
                    progress: 0,
                    status: 'pending',
                    error: null
                });
                
                this.totalSize += file.size;
            });
            
            if (errors.length > 0) {
                this.validationErrors.files = errors.join(', ');
            } else {
                delete this.validationErrors.files;
            }
        },
        
        removeFile(id) {
            const index = this.files.findIndex(f => f.id === id);
            if (index > -1) {
                this.totalSize -= this.files[index].file.size;
                this.files.splice(index, 1);
            }
        },
        
        addTag() {
            if (this.tagInput.trim() && !this.tags.includes(this.tagInput.trim())) {
                this.tags.push(this.tagInput.trim());
                this.tagInput = '';
            }
        },
        
        removeTag(tag) {
            this.tags = this.tags.filter(t => t !== tag);
        },
        
        validateForm() {
            this.validationErrors = {};
            
            if (this.files.length === 0) {
                this.validationErrors.files = 'Pilih minimal 1 file untuk diupload';
            }
            
            if (!this.form.kategori_id) {
                this.validationErrors.kategori_id = 'Pilih kategori';
            }
            
            // Validate judul per file
            const filesWithoutTitle = this.files.filter(f => !f.title.trim());
            if (filesWithoutTitle.length > 0) {
                this.validationErrors.fileTitle = `${filesWithoutTitle.length} file belum memiliki judul`;
            }
            
            return Object.keys(this.validationErrors).length === 0;
        },
        
        async submitForm() {
            if (!this.validateForm()) {
                document.querySelector('[x-ref="titleInput"]')?.focus();
                return;
            }
            
            this.uploading = true;
            const token = document.querySelector('input[name="_token"]').value;
            let completed = 0;
            
            for (const fileItem of this.files) {
                const formData = new FormData();
                formData.append('_token', token);
                formData.append('file', fileItem.file);
                formData.append('judul', fileItem.title);
                formData.append('deskripsi', fileItem.description);
                formData.append('tipe', fileItem.file.type.startsWith('image/') ? 'foto' : 'video');
                formData.append('kategori_id', this.form.kategori_id);
                formData.append('tags', JSON.stringify(this.tags));
                formData.append('visibility', this.visibility);
                formData.append('event_date', this.eventDate);
                formData.append('photographer', this.photographer);
                
                const xhr = new XMLHttpRequest();
                
                xhr.upload.addEventListener('progress', (e) => {
                    if (e.lengthComputable) {
                        fileItem.progress = Math.round((e.loaded / e.total) * 100);
                        this.uploadProgress = Math.round(((completed * 100) + fileItem.progress) / this.files.length);
                    }
                });
                
                xhr.addEventListener('load', () => {
                    if (xhr.status === 200 || xhr.status === 201) {
                        fileItem.status = 'success';
                        completed++;
                        
                        if (completed === this.files.length) {
                            this.uploading = false;
                            this.uploadProgress = 100;
                            this.successMessage = `${completed} media berhasil diunggah!`;
                            this.showSuccessModal = true;
                            localStorage.removeItem('mediaDraft');
                            
                            setTimeout(() => {
                                window.location.href = '{{ route('admin.media.index') }}';
                            }, 2000);
                        }
                    } else {
                        fileItem.status = 'error';
                            try {
                            const response = JSON.parse(xhr.responseText);
                            fileItem.error = response.message || 'Gagal mengunggah file';
                            console.error('Upload error:', response);
                        } catch (e) {
                            fileItem.error = `Error ${xhr.status}: ${xhr.statusText}`;
                            console.error('Upload error:', xhr.responseText);
                        }
                        completed++;
                    }
                });
                
                xhr.addEventListener('error', () => {
                    fileItem.status = 'error';
                    fileItem.error = 'Koneksi terputus';
                    console.error('XHR error');
                    completed++;
                });
                
                xhr.open('POST', '{{ route('admin.media.store') }}', true);
                xhr.send(formData);
            }
        }
    };
}
</script>
@endpush
@endsection
