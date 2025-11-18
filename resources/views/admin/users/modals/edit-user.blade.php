<!-- Edit User Modal -->
<template x-if="showEditModal && selectedUser">
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-2xl w-full max-h-90vh overflow-y-auto">
            <div class="bg-blue-50 dark:bg-blue-900/30 px-6 py-5 border-b border-blue-200 dark:border-blue-700 flex justify-between items-center sticky top-0">
                <h2 class="text-xl font-semibold text-blue-700 dark:text-blue-300 flex items-center gap-2">
                    <i class="fa-solid fa-edit"></i>
                    Edit Pengguna
                </h2>
                <button @click="closeModal()" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 text-2xl">
                    <i class="fa-solid fa-x"></i>
                </button>
            </div>

            <div class="p-6">
                <form @submit.prevent="submitEditUser()" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <i class="fa-solid fa-user absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="text" x-model="form.name" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-blue-500 dark:bg-slate-700 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Email</label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-3 top-3.5 text-gray-400"></i>
                            <input type="email" x-model="form.email" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-blue-500 dark:bg-slate-700 dark:text-white">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-white mb-3">
                            <input type="checkbox" x-model="showPasswordFields" class="w-4 h-4 rounded">
                            Ubah Password
                        </label>
                        <template x-if="showPasswordFields">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="relative">
                                    <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                                    <input type="password" x-model="form.password" placeholder="Password baru" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-blue-500 dark:bg-slate-700 dark:text-white">
                                </div>
                                <div class="relative">
                                    <i class="fa-solid fa-lock absolute left-3 top-3.5 text-gray-400"></i>
                                    <input type="password" x-model="form.passwordConfirm" placeholder="Konfirmasi password" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-blue-500 dark:bg-slate-700 dark:text-white">
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">Role</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-start p-3 border-2 rounded-lg cursor-pointer transition" :class="form.role === 'admin' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/30' : 'border-gray-300 dark:border-slate-600'">
                                <input type="radio" x-model="form.role" value="admin" class="mt-1 mr-3">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white flex items-center gap-1">
                                        <i class="fa-solid fa-shield-check"></i>
                                        Admin
                                    </p>
                                </div>
                            </label>
                            <label class="flex items-start p-3 border-2 rounded-lg cursor-pointer transition" :class="form.role === 'guest' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/30' : 'border-gray-300 dark:border-slate-600'">
                                <input type="radio" x-model="form.role" value="guest" class="mt-1 mr-3">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white flex items-center gap-1">
                                        <i class="fa-solid fa-user"></i>
                                        Guest
                                    </p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-3">Status</label>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="form.status = !form.status" :class="form.status ? 'bg-green-500' : 'bg-gray-300'" class="relative w-14 h-8 rounded-full transition">
                                <div :class="form.status ? 'translate-x-7' : 'translate-x-1'" class="absolute top-1 w-6 h-6 bg-white rounded-full transition"></div>
                            </button>
                            <span class="text-sm font-medium" :class="form.status ? 'text-green-600' : 'text-gray-600'" x-text="form.status ? 'Aktif' : 'Tidak Aktif'"></span>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 dark:text-white mb-2">Bio</label>
                        <textarea x-model="form.bio" rows="3" class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-lg focus:border-blue-500 dark:bg-slate-700 dark:text-white resize-none"></textarea>
                    </div>

                    <div class="md:col-span-2 text-xs text-gray-600 dark:text-gray-400 space-y-1">
                        <p><i class="fa-solid fa-clock mr-2"></i>Terdaftar: <span x-text="formatDate(selectedUser.created_at)"></span></p>
                        <p><i class="fa-solid fa-user-check mr-2"></i>Terakhir login: <span x-text="selectedUser.last_login_at ? formatDate(selectedUser.last_login_at) : 'Belum pernah'"></span></p>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50 dark:bg-slate-700/50 px-6 py-4 border-t border-gray-200 dark:border-slate-700 flex justify-end gap-3 sticky bottom-0">
                <button @click="closeModal()" class="px-6 py-2.5 bg-white dark:bg-slate-700 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-slate-600 rounded-lg hover:bg-gray-50 transition font-semibold">
                    Batal
                </button>
                <button @click="submitEditUser()" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-md transition flex items-center gap-2">
                    <i class="fa-solid fa-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</template>
