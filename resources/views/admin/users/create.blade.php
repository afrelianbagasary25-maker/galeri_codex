@extends('layouts.admin_tailwind')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-slate-900 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 mb-2">
                <a href="{{ route('admin.dashboard') }}" class="text-teal-600 hover:text-teal-700 font-medium">Dashboard</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <a href="{{ route('admin.users.index') }}" class="text-teal-600 hover:text-teal-700 font-medium">Manajemen Pengguna</a>
                <i class="fa-solid fa-chevron-right text-xs"></i>
                <span class="text-gray-900 dark:text-white font-medium">Tambah Pengguna</span>
            </div>
            
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Tambah Pengguna Baru</h1>
            <p class="text-gray-600 dark:text-gray-400">Tambahkan pengguna baru ke sistem galeri sekolah</p>
        </div>

        <!-- Form -->
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-6">
            <form id="createUserForm" enctype="multipart/form-data">
                @csrf
                
                <div class="space-y-6">
                    <!-- Photo Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Foto Profil (Opsional)</label>
                        <div class="flex items-center gap-6">
                            <!-- Photo Preview -->
                            <div class="relative">
                                <div id="photoPreview" class="w-24 h-24 rounded-full bg-gray-200 dark:bg-slate-700 flex items-center justify-center border-2 border-dashed border-gray-300 dark:border-slate-600">
                                    <i class="fa-solid fa-user text-2xl text-gray-400"></i>
                                </div>
                                <img id="photoPreviewImg" class="w-24 h-24 rounded-full object-cover border-2 border-teal-500 hidden" alt="Preview">
                            </div>
                            
                            <!-- Upload Controls -->
                            <div class="flex-1">
                                <input type="file" id="photo" name="photo" accept="image/*" class="hidden" @change="previewPhoto">
                                <button type="button" onclick="document.getElementById('photo').click()" 
                                        class="px-4 py-2 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium transition-colors">
                                    <i class="fa-solid fa-upload mr-2"></i>Pilih Foto
                                </button>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Format: JPG, PNG (Maks. 2MB)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" required
                               class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-slate-700 dark:text-white transition-colors"
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" required
                               class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-slate-700 dark:text-white transition-colors"
                               placeholder="Masukkan alamat email">
                    </div>

                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Role <span class="text-red-500">*</span>
                        </label>
                        <select id="role" name="role" required
                                class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-slate-700 dark:text-white transition-colors">
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="guest">Guest</option>
                        </select>
                    </div>

                    <!-- Bio -->
                    <div>
                        <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Bio (Opsional)
                        </label>
                        <textarea id="bio" name="bio" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-slate-700 dark:text-white transition-colors resize-none"
                                  placeholder="Deskripsi singkat tentang pengguna"></textarea>
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <textarea id="password" name="password" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 dark:bg-slate-700 dark:text-white transition-colors"
                                  placeholder="Masukkan password"></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex gap-4 pt-6 border-t border-gray-200 dark:border-slate-700">
                        <button type="submit" 
                                class="flex-1 px-6 py-3 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-user-plus"></i>
                            Tambah Pengguna
                        </button>
                        <a href="{{ route('admin.users.index') }}" 
                           class="flex-1 px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2 text-center">
                            <i class="fa-solid fa-arrow-left"></i>
                            Kembali
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Loading Overlay -->
        <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white dark:bg-slate-800 rounded-lg p-6 flex items-center gap-4">
                <div class="w-8 h-8 border-4 border-teal-600 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-gray-900 dark:text-white font-medium">Menambahkan pengguna...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('photoPreview');
    const previewImg = document.getElementById('photoPreviewImg');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.classList.add('hidden');
            previewImg.src = e.target.result;
            previewImg.classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    }
}

// Form Submission
document.getElementById('createUserForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    loadingOverlay.classList.remove('hidden');
    
    fetch('{{ route("admin.users.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        loadingOverlay.classList.add('hidden');
        
        if (data.success) {
            alert(data.message);
            window.location.href = '{{ route("admin.users.index") }}';
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        loadingOverlay.classList.add('hidden');
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menambahkan pengguna');
    });
});
</script>
@endpush