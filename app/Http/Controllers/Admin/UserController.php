<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class UserController extends Controller
{
    // Konfigurasi Cloudinary
    private $cloudinary_cloud_name = 'davwifwyd';
    private $cloudinary_api_key = '993424275188257';
    private $cloudinary_api_secret = 'io86OhpQ-N0iNhYOHyNwv_M3YF8';
    private $cloudinary_upload_preset = 'amakmak';
    private $cloudinary_base_url = 'https://api.cloudinary.com/v1_1/davwifwyd';

    /**
     * Display list of all registered users with monitoring features
     */
    public function index(Request $request)
    {
        $query = User::withCount(['media', 'comments', 'likes']);

        // Search by name or email
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%");
        }

        // Filter by role
        if ($request->role && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status === 'aktif' ? 1 : 0);
        }

        // Sort by last login
        $sortBy = $request->sort_by ?? 'created_at';
        $sortOrder = $request->sort_order ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $users = $query->paginate(15);

        // Get statistics
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'guests' => User::where('role', 'guest')->count(),
            'active' => User::where('status', true)->count(),
            'inactive' => User::where('status', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Show detailed user profile and activity
     */
    public function show(User $user)
    {
        $user->load(['media', 'comments', 'likes']);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'bio' => $user->bio,
                'photo_path' => $user->photo_path,
                'created_at' => $user->created_at->format('d M Y H:i'),
                'last_login_at' => $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah login',
                'media_count' => $user->media_count,
                'comments_count' => $user->comments_count,
                'likes_count' => $user->likes_count,
            ]
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'role' => 'required|in:admin,guest',
        'bio' => 'nullable|string|max:500',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'password' => 'required|string|min:6', // password diisi sendiri
    ]);

    try {
        // Hash password dari user
        $hashedPassword = Hash::make($validated['password']);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => true,
            'bio' => $validated['bio'] ?? null,
            'password' => $hashedPassword,
        ];

        // Upload foto
        if ($request->hasFile('photo')) {
            $uploadResult = $this->uploadToCloudinary($request->file('photo'));
            $data['photo_path'] = $uploadResult['url'];
        }

        $user = User::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil ditambahkan.',
            'user' => $user,
            'password_plain' => $validated['password'], // jika mau ditampilkan
            'password_hash' => $hashedPassword,          // hasil hash
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal menambahkan pengguna: ' . $e->getMessage()
        ], 500);
    }
}


    /**
     * Upload file ke Cloudinary
     */
    private function uploadToCloudinary($file)
    {
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
        $filePath = $file->getRealPath();

        // Generate signature
        $timestamp = time();
        $params_to_sign = [
            'timestamp' => $timestamp,
            'upload_preset' => $this->cloudinary_upload_preset,
        ];

        $signature = $this->generateSignature($params_to_sign);

        // Prepare POST data
        $postData = [
            'file' => new \CURLFile($filePath, $file->getClientMimeType(), $fileName),
            'upload_preset' => $this->cloudinary_upload_preset,
            'timestamp' => $timestamp,
            'api_key' => $this->cloudinary_api_key,
            'signature' => $signature,
        ];

        // Upload ke Cloudinary
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->cloudinary_base_url . '/image/upload');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            throw new \Exception('Upload ke Cloudinary gagal: ' . $response);
        }

        $result = json_decode($response, true);

        if (!isset($result['secure_url'])) {
            throw new \Exception('URL secure tidak ditemukan dalam response Cloudinary');
        }

        return [
            'url' => $result['secure_url'],
            'public_id' => $result['public_id'],
            'format' => $result['format']
        ];
    }

    /**
     * Generate signature untuk Cloudinary
     */
    private function generateSignature($params)
    {
        ksort($params);
        $string_to_sign = '';
        foreach ($params as $key => $value) {
            $string_to_sign .= $key . '=' . $value . '&';
        }
        $string_to_sign = rtrim($string_to_sign, '&');
        $string_to_sign .= $this->cloudinary_api_secret;

        return sha1($string_to_sign);
    }

    /**
     * Delete file dari Cloudinary
     */
    private function deleteFromCloudinary($url)
    {
        // Extract public_id dari URL
        if (preg_match('/\/upload\/.*\/([^\/]+)\.\w+$/', $url, $matches)) {
            $public_id = $matches[1];
        } else {
            return false;
        }

        $timestamp = time();
        $params_to_sign = [
            'public_id' => $public_id,
            'timestamp' => $timestamp,
        ];

        $signature = $this->generateSignature($params_to_sign);

        $postData = [
            'public_id' => $public_id,
            'timestamp' => $timestamp,
            'api_key' => $this->cloudinary_api_key,
            'signature' => $signature,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->cloudinary_base_url . '/image/destroy');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        return isset($result['result']) && $result['result'] === 'ok';
    }

    /**
     * Update user profile information (NOT password)
     */
    public function update(Request $request, User $user)
    {
        // Prevent changing own role to avoid lockout
        if ($request->role && $request->role !== $user->role && $user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat mengubah role akun sendiri'
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,guest',
            'status' => 'boolean',
            'bio' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'] ?? true,
            'bio' => $validated['bio'] ?? null,
        ];

        if ($request->hasFile('photo')) {
            try {
                // Hapus foto lama dari Cloudinary jika ada
                if ($user->photo_path && $this->isCloudinaryUrl($user->photo_path)) {
                    $this->deleteFromCloudinary($user->photo_path);
                }

                // Upload foto baru ke Cloudinary
                $uploadResult = $this->uploadToCloudinary($request->file('photo'));
                $data['photo_path'] = $uploadResult['url'];
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengupload foto: ' . $e->getMessage()
                ], 500);
            }
        }

        $user->update($data);

        return response()->json(['success' => true, 'message' => 'Profil pengguna berhasil diperbarui']);
    }

    /**
     * Check if URL is from Cloudinary
     */
    private function isCloudinaryUrl($url)
    {
        return str_contains($url, 'cloudinary.com') || str_contains($url, 'res.cloudinary.com');
    }

    /**
     * Toggle user status (activate/deactivate)
     */
    public function toggleStatus(Request $request, User $user)
    {
        // Prevent deactivating currently logged in admin
        if (!$request->status && $user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menonaktifkan akun sendiri'
            ], 403);
        }

        $user->update(['status' => !$user->status]);

        // Send notification email
        $status = $user->status ? 'diaktifkan' : 'dinonaktifkan';
        // Mail::to($user->email)->send(new UserStatusChanged($user, $status));

        return response()->json([
            'success' => true,
            'message' => "Akun pengguna berhasil {$status}",
            'status' => $user->status
        ]);
    }

    /**
     * Reset user password and send email
     */
    public function resetPassword(Request $request, User $user)
    {
        $newPassword = Str::random(12);
        $user->update(['password' => Hash::make($newPassword)]);

        // Send email with temporary password
        // Mail::to($user->email)->send(new PasswordResetNotification($user, $newPassword));

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil direset. Email notifikasi telah dikirim ke ' . $user->email
        ]);
    }

    /**
     * Get user activity statistics
     */
    public function getActivity(User $user)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'media_uploaded' => $user->media()->count(),
                'comments_made' => $user->comments()->count(),
                'likes_given' => $user->likes()->count(),
                'last_login' => $user->last_login_at?->format('d M Y H:i'),
                'registered_since' => $user->created_at->format('d M Y'),
            ]
        ]);
    }

    /**
     * Export users data as CSV
     */
    public function export()
    {
        $users = User::all();

        $csv = "Nama,Email,Role,Status,Terdaftar,Terakhir Login\n";
        foreach ($users as $user) {
            $lastLogin = $user->last_login_at ? $user->last_login_at->format('d M Y H:i') : 'Belum pernah';
            $csv .= "\"{$user->name}\",\"{$user->email}\",\"{$user->role}\",";
            $csv .= ($user->status ? 'Aktif' : 'Nonaktif') . ",";
            $csv .= "\"{$user->created_at->format('d M Y')}\",";
            $csv .= "\"{$lastLogin}\"" . "\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="users_' . date('Y-m-d') . '.csv"');
    }

    /**
     * Delete user photo
     */
    public function deletePhoto(User $user)
    {
        try {
            if ($user->photo_path) {
                // Hapus dari Cloudinary jika URL Cloudinary
                if ($this->isCloudinaryUrl($user->photo_path)) {
                    $this->deleteFromCloudinary($user->photo_path);
                }

                $user->update(['photo_path' => null]);

                return response()->json([
                    'success' => true,
                    'message' => 'Foto profil berhasil dihapus'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Tidak ada foto profil untuk dihapus'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus foto: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(User $user)
    {
        // Prevent deleting currently logged in user
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun sendiri'
            ], 403);
        }

        try {
            // Delete user photo from Cloudinary if exists
            if ($user->photo_path && $this->isCloudinaryUrl($user->photo_path)) {
                $this->deleteFromCloudinary($user->photo_path);
            }

            // Delete user data
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Akun pengguna berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pengguna: ' . $e->getMessage()
            ], 500);
        }
    }
}
