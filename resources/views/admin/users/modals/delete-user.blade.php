<!-- Delete User Modal -->
<template x-if="showDeleteModal && selectedUser">
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-md w-full p-6">
            <!-- Icon -->
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center animate-pulse">
                    <i class="fa-solid fa-triangle-exclamation text-3xl text-red-600 dark:text-red-400"></i>
                </div>
            </div>

            <!-- Heading -->
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white text-center mb-4">Hapus Pengguna</h2>

            <!-- Description -->
            <div class="space-y-3 mb-6 text-center text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                <p>Apakah Anda yakin ingin menghapus akun <strong class="text-gray-900 dark:text-white" x-text="selectedUser.name"></strong>?</p>
                <p>Email: <strong class="text-gray-900 dark:text-white" x-text="selectedUser.email"></strong></p>
                <p>Semua data media, komentar, dan aktivitas pengguna akan ikut terhapus.</p>
                <p class="text-red-600 dark:text-red-400 font-semibold">Tindakan ini tidak dapat dibatalkan.</p>
            </div>

            <!-- Warning Box -->
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6 flex gap-3">
                <i class="fa-solid fa-alert-triangle text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5"></i>
                <p class="text-sm text-red-700 dark:text-red-300">
                    <strong>Peringatan:</strong> Data yang dihapus tidak dapat dikembalikan.
                </p>
            </div>

            <!-- Confirmation Checkbox -->
            <label class="flex items-center gap-3 mb-6 cursor-pointer">
                <input type="checkbox" x-model="confirmDelete" class="w-4 h-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    Saya mengerti dan yakin ingin menghapus akun ini
                </span>
            </label>

            <!-- Buttons -->
            <div class="flex gap-3">
                <button @click="closeModal()" class="flex-1 px-4 py-2.5 bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-slate-600 transition font-semibold">
                    Batal
                </button>
                <button @click="deleteUser()" :disabled="!confirmDelete" 
                        class="flex-1 px-4 py-2.5 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-lg transition font-semibold flex items-center justify-center gap-2">
                    <i class="fa-solid fa-trash"></i>
                    Hapus Permanen
                </button>
            </div>
        </div>
    </div>
</template>
