<!-- Add User Modal -->
<template x-if="showAddModal">
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-2xl w-full max-h-90vh overflow-y-auto">
            <!-- Header -->
            <div class="bg-teal-50 dark:bg-teal-900/30 px-6 py-5 border-b border-teal-200 dark:border-teal-700 flex justify-between items-center sticky top-0">
                <h2 class="text-xl font-semibold text-teal-700 dark:text-teal-300 flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i>
                    Tambah Pengguna Baru
                </h2>
                <button @click="closeModal()" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100 text-2xl">
                    <i class="fa-solid fa-x"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="p-6">
                <form @submit.prevent="submitAddUser()" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Nama Lengkap -->
                    <div class="md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-user absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="text" x-model="form.name" placeholder="Masukkan nama lengkap"
                                   :class="errors.name ? 'border-red-500 bg-red-50' : 'border-gray-300 focus:border-teal-500'"
                                   class="w-full pl-10 pr-4 py-2.5 border rounded-lg focus:ring-1 focus:ring-teal-500 dark:bg-slate-700 dark:text-white dark:border-slate-600">
                        </div>
                        <template x-if="errors.name">
                            <p class="text-red-600 text-xs mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span x-text="errors.name[0]"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Email -->
                    <div class="md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="email" x-model="form.email" placeholder="nama@sekolah.com"
                                   :class="errors.email ? 'border-red-500 bg-red-50' : 'border-gray-300 focus:border-teal-500'"
                                   class="w-full pl-10 pr-4 py-2.5 border rounded-lg focus:ring-1 focus:ring-teal-500 dark:bg-slate-700 dark:text-white dark:border-slate-600">
                        </div>
                        <template x-if="errors.email">
                            <p class="text-red-600 text-xs mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span x-text="errors.email[0]"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Password -->
                    <div class="md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="password" x-model="form.password" placeholder="Minimal 8 karakter"
                                   :class="errors.password ? 'border-red-500 bg-red-50' : 'border-gray-300 focus:border-teal-500'"
                                   class="w-full pl-10 pr-4 py-2.5 border rounded-lg focus:ring-1 focus:ring-teal-500 dark:bg-slate-700 dark:text-white dark:border-slate-600">
                        </div>
                        <template x-if="errors.password">
                            <p class="text-red-600 text-xs mt-1 flex items-center gap-1">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span x-text="errors.password[0]"></span>
                            </p>
                        </template>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="password" x-model="form.passwordConfirm" placeholder="Ketik ulang password"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:border-teal-500 focus:ring-1 focus:ring-teal-500 dark:bg-slate-700 dark:text-white dark:border-slate-600">
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">
                            Role <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-start p-3 border-2 rounded-lg cursor-pointer transition"
                                   :class="form.role === 'admin' ? 'border-teal-500 bg-teal-50 dark:bg-teal-900/30' : 'border-gray-300 dark:border-slate-600 hover:border-teal-300'">
                                <input type="radio" x-model="form.role" value="admin" class="mt-1 mr-3">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white flex items-center gap-1">
                                        <i class="fa-solid fa-shield-check text-teal-600"></i>
                                        Admin
                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Akses penuh ke semua fitur</p>
                                </div>
                            </label>

                            <label class="flex items-start p-3 border-2 rounded-lg cursor-pointer transition"
                                   :class="form.role === 'guest' ? 'border-teal-500 bg-teal-50 dark:bg-teal-900/30' : 'border-gray-300 dark:border-slate-600 hover:border-teal-300'">
                                <input type="radio" x-model="form.role" value="guest" class="mt-1 mr-3">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white flex items-center gap-1">
                                        <i class="fa-solid fa-user text-blue-600"></i>
                                        Guest
                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Akses terbatas lihat galeri</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">Status</label>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="form.status = !form.status"
                                    :class="form.status ? 'bg-green-500' : 'bg-gray-300'"
                                    class="relative w-14 h-8 rounded-full transition focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <div :class="form.status ? 'translate-x-7' : 'translate-x-1'"
                                     class="absolute top-1 w-6 h-6 bg-white rounded-full transition"></div>
                            </button>
                            <span class="text-sm font-medium" :class="form.status ? 'text-green-600' : 'text-gray-600'" 
                                  x-text="form.status ? 'Aktif' : 'Tidak Aktif'"></span>
                        </div>
                    </div>

                    <!-- Bio -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Bio (Opsional)</label>
                        <textarea x-model="form.bio" placeholder="Tuliskan bio singkat opsional" rows="3"
                                  class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-teal-500 focus:ring-1 focus:ring-teal-500 dark:bg-slate-700 dark:text-white resize-none"></textarea>
                        <p class="text-xs text-gray-500 mt-1 text-right">
                            <span x-text="form.bio.length"></span>/200
                        </p>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 dark:bg-slate-700/50 px-6 py-4 border-t border-gray-200 dark:border-slate-700 flex justify-end gap-3 sticky bottom-0">
                <button @click="closeModal()" class="px-6 py-2.5 bg-white dark:bg-slate-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-slate-600 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-600 transition font-semibold">
                    Batal
                </button>
                <button @click="submitAddUser()" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-lg font-semibold shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-save"></i>
                    Simpan
                </button>
            </div>
        </div>
    </div>
</template>
