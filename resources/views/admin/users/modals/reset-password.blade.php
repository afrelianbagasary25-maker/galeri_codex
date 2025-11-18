<!-- Reset Password Modal -->
<template x-if="showResetModal && selectedUser">
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-lg w-full">
            <!-- Header -->
            <div class="bg-orange-50 dark:bg-orange-900/30 px-6 py-5 border-b border-orange-200 dark:border-orange-700 flex justify-between items-center sticky top-0">
                <h2 class="text-xl font-semibold text-orange-700 dark:text-orange-300 flex items-center gap-2">
                    <i class="fa-solid fa-key"></i>
                    Reset Password untuk <span x-text="selectedUser.name" class="font-bold"></span>
                </h2>
                <button @click="closeModal()" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 text-2xl">
                    <i class="fa-solid fa-x"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6">
                <!-- Info Box -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6 flex gap-3">
                    <i class="fa-solid fa-info-circle text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5"></i>
                    <p class="text-sm text-blue-700 dark:text-blue-300">
                        Password akan direset dan pengguna akan menerima email untuk login dengan password baru.
                    </p>
                </div>

                <!-- Form -->
                <form @submit.prevent="submitResetPassword()" class="space-y-5">
                    <!-- New Password -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="password" x-model="resetForm.password" placeholder="Minimal 8 karakter"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-orange-500 focus:ring-1 focus:ring-orange-500 dark:bg-slate-700 dark:text-white">
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="password" x-model="resetForm.passwordConfirm" placeholder="Ketik ulang password"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-orange-500 focus:ring-1 focus:ring-orange-500 dark:bg-slate-700 dark:text-white">
                        </div>
                    </div>

                    <!-- Send Email Checkbox -->
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" x-model="resetForm.sendEmail" class="w-4 h-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 flex items-center gap-2">
                            <i class="fa-solid fa-envelope"></i>
                            Kirim email notifikasi ke pengguna
                        </span>
                    </label>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 dark:bg-slate-700/50 px-6 py-4 border-t border-gray-200 dark:border-slate-700 flex justify-end gap-3 sticky bottom-0">
                <button @click="closeModal()" class="px-6 py-2.5 bg-white dark:bg-slate-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-slate-600 rounded-lg hover:bg-gray-50 transition font-semibold">
                    Batal
                </button>
                <button @click="submitResetPassword()" class="px-6 py-2.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-key"></i>
                    Reset Password
                </button>
            </div>
        </div>
    </div>
</template>
