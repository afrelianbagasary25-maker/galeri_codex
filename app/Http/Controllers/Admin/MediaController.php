<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Media;
use App\Models\User;
use App\Models\Kategori;
use Illuminate\Support\Facades\Cache;

class MediaController extends Controller
{
    // Konfigurasi Cloudinary
    private $cloudinary_cloud_name = 'davwifwyd';
    private $cloudinary_api_key = '993424275188257';
    private $cloudinary_api_secret = 'io86OhpQ-N0iNhYOHyNwv_M3YF8';
    private $cloudinary_upload_preset = 'amakmak';
    private $cloudinary_base_url = 'https://api.cloudinary.com/v1_1/davwifwyd';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $media = Media::with('user')->latest()->paginate(10);
        
        // Return JSON for AJAX requests
        if (request()->wantsJson() || request()->query('ajax')) {
            return view('admin.media.index', compact('media'))->render();
        }
        
        return view('admin.media.index', compact('media'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Cache::remember('kategoris_dropdown', 3600, function () {
            return Kategori::where('status', true)
                ->orderBy('nama')
                ->get(['id', 'nama']);
        });

        return view('admin.media.create', compact('kategoris'));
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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori_id' => 'required|integer|exists:kategoris,id',
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,svg,mp4,avi,mov|max:20480',
            'tipe' => 'required|in:foto,video',
        ], [
            'kategori_id.required' => 'Pilih kategori',
            'kategori_id.exists' => 'Kategori tidak valid',
        ]);

        try {
            // Upload ke Cloudinary
            $uploadResult = $this->uploadToCloudinary($request->file('file'));
            
            // Tentukan tipe berdasarkan ekstensi file
            $file = $request->file('file');
            $mime = $file->getClientMimeType();
            $tipe = str_starts_with($mime, 'image/') ? 'foto' : 'video';

            Media::create([
                'user_id'     => auth()->id(),
                'judul'       => $validated['judul'],
                'deskripsi'   => $validated['deskripsi'] ?? null,
                'kategori_id' => $validated['kategori_id'],
                'path_or_url' => $uploadResult['url'],
                'tipe'        => $tipe,
                'platform'    => 'cloudinary',
            ]);

            // If AJAX request, return JSON
            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Media berhasil diunggah ke Cloudinary']);
            }

            // Otherwise redirect with flash message
            return redirect()->route('admin.media.index')->with('success', 'Media berhasil diunggah ke Cloudinary');

        } catch (\Exception $e) {
            // If AJAX request, return JSON error
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Gagal mengunggah media: ' . $e->getMessage()], 500);
            }

            // Otherwise redirect back with error
            return redirect()->back()->with('error', 'Gagal mengunggah media: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Media $media)
    {
        $kategoris = Cache::remember('kategoris_dropdown', 3600, function () {
            return Kategori::where('status', true)
                ->orderBy('nama')
                ->get(['id', 'nama']);
        });

        return view('admin.media.edit', compact('media', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori_id' => 'required|integer|exists:kategoris,id',
            'file' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,mp4,avi,mov|max:20480',
        ], [
            'kategori_id.required' => 'Pilih kategori',
            'kategori_id.exists' => 'Kategori tidak valid',
        ]);

        $data = [
            'judul'       => $validated['judul'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'kategori_id' => $validated['kategori_id'],
        ];

        if ($request->hasFile('file')) {
            try {
                // Hapus file lama dari Cloudinary jika ada
                if ($media->path_or_url && $media->platform === 'cloudinary') {
                    $this->deleteFromCloudinary($media->path_or_url);
                }

                // Upload file baru ke Cloudinary
                $uploadResult = $this->uploadToCloudinary($request->file('file'));
                
                $file = $request->file('file');
                $mime = $file->getClientMimeType();
                $tipe = str_starts_with($mime, 'image/') ? 'foto' : 'video';

                $data['path_or_url'] = $uploadResult['url'];
                $data['tipe'] = $tipe;
                $data['platform'] = 'cloudinary';

            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => 'Gagal mengupdate media: ' . $e->getMessage()], 500);
            }
        }

        $media->update($data);

        return response()->json(['success' => true, 'message' => 'Media berhasil diperbarui']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Media $media)
    {
        try {
            // Hapus file dari Cloudinary jika platform adalah cloudinary
            if ($media->path_or_url && $media->platform === 'cloudinary') {
                $this->deleteFromCloudinary($media->path_or_url);
            }

            $media->delete();

            return redirect()->route('admin.media.index')
                ->with('success', 'Media berhasil dihapus dari Cloudinary.');

        } catch (\Exception $e) {
            return redirect()->route('admin.media.index')
                ->with('error', 'Gagal menghapus media: ' . $e->getMessage());
        }
    }
}