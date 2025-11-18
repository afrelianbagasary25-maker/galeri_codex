<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('guest.contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telepon' => ['required', 'string', 'max:20'],
            'subjek' => ['required', 'string', 'max:255'],
            'pesan' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        // TODO: Simpan ke database atau kirim email
        // Untuk sekarang, hanya menampilkan success message
        
        return back()->with('success', 'Pesan Anda telah dikirim! Kami akan segera menghubungi Anda.');
    }
}
