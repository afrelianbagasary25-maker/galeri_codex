<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agendas = Agenda::latest()->paginate(10);
        return view('admin.agendas.index', compact('agendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.agendas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date_format:d/m/Y H:i',
            'tanggal_selesai' => 'nullable|date_format:d/m/Y H:i|after:tanggal_mulai',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,selesai,dibatalkan',
            'kategori' => 'required|in:akademik,ekstrakurikuler,umum',
        ]);

        // Convert format to Y-m-d H:i for storage
        $validated['tanggal_mulai'] = \Carbon\Carbon::createFromFormat('d/m/Y H:i', $validated['tanggal_mulai'])->format('Y-m-d H:i:00');
        if ($validated['tanggal_selesai']) {
            $validated['tanggal_selesai'] = \Carbon\Carbon::createFromFormat('d/m/Y H:i', $validated['tanggal_selesai'])->format('Y-m-d H:i:00');
        }

        $validated['user_id'] = auth()->id();
        Agenda::create($validated);

        return redirect()->route('admin.agendas.index')->with('success', 'Agenda berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Agenda $agenda)
    {
        return view('admin.agendas.show', compact('agenda'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Agenda $agenda)
    {
        return view('admin.agendas.edit', compact('agenda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Agenda $agenda)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date_format:d/m/Y H:i',
            'tanggal_selesai' => 'nullable|date_format:d/m/Y H:i|after:tanggal_mulai',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:aktif,selesai,dibatalkan',
            'kategori' => 'required|in:akademik,ekstrakurikuler,umum',
        ]);

        // Convert format to Y-m-d H:i for storage
        $validated['tanggal_mulai'] = \Carbon\Carbon::createFromFormat('d/m/Y H:i', $validated['tanggal_mulai'])->format('Y-m-d H:i:00');
        if ($validated['tanggal_selesai']) {
            $validated['tanggal_selesai'] = \Carbon\Carbon::createFromFormat('d/m/Y H:i', $validated['tanggal_selesai'])->format('Y-m-d H:i:00');
        }

        $agenda->update($validated);

        return redirect()->route('admin.agendas.index')->with('success', 'Agenda berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return redirect()->route('admin.agendas.index')->with('success', 'Agenda berhasil dihapus');
    }
}
