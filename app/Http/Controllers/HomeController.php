<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Agenda;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Debug: Get all media to check what's in the database
        $allMedia = Media::latest()->get();
        $recentPhotos = Media::where('tipe', 'foto')->latest()->take(6)->get();
        
        // If no photos found with tipe='foto', try without filter
        if ($recentPhotos->isEmpty()) {
            $recentPhotos = Media::latest()->take(6)->get();
        }
        
        // Get recent agendas
        $upcomingAgendas = Agenda::where('status', '!=', 'dibatalkan')
            ->orderBy('tanggal_mulai', 'asc')
            ->take(3)
            ->get();
        
        return view('home', compact('recentPhotos', 'upcomingAgendas'));
    }
}
