<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::where('status', '!=', 'dibatalkan')
            ->orderBy('tanggal_mulai', 'asc')
            ->paginate(9);
        
        return view('guest.agendas', compact('agendas'));
    }

    public function show(Agenda $agenda)
    {
        return view('guest.agenda_detail', compact('agenda'));
    }
}
