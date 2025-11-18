<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;

class MediaActionController extends Controller
{
    public function download(Media $media)
    {
        $url = $media->path_or_url;

        // Cek URL Cloudinary valid
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Ambil nama file dari URL
        $filename = basename(parse_url($url, PHP_URL_PATH));

        // Ambil file dari Cloudinary (stream)
        $fileContents = @file_get_contents($url);

        if ($fileContents === false) {
            abort(404, 'Gagal mengunduh file dari Cloudinary.');
        }

        return response($fileContents)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }
}
