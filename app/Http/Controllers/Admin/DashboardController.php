<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Like;
use App\Models\Comment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Real data from database
            $stats = [
                'total_foto' => Media::where('tipe', 'foto')->count() ?? 0,
                'total_kategori' => Kategori::count() ?? 0,
                'total_video' => Media::where('tipe', 'video')->count() ?? 0,
                'total_like' => Like::count() ?? 0,
                'total_komentar' => Comment::count() ?? 0,
                'total_pengguna' => User::count() ?? 0,
                'recent_media' => Media::with('user')->latest()->take(5)->get(),
            ];

            // Build activities feed (real data)
            $activities = collect();

            // Recent users
            $recentUsers = User::latest()->take(5)->get()->map(function ($u) {
                return [
                    'type' => 'Pengguna Baru',
                    'desc' => $u->name . ' mendaftar',
                    'time' => $u->created_at,
                ];
            });

            // Recent media
            $recentMedias = Media::latest()->take(5)->get()->map(function ($m) {
                $judul = $m->judul ?? $m->title ?? 'Media';
                return [
                    'type' => 'Media Baru',
                    'desc' => 'Media "' . $judul . '" diunggah',
                    'time' => $m->created_at,
                ];
            });

            // Recent comments
            $recentComments = Comment::latest()->take(5)->get()->map(function ($c) {
                return [
                    'type' => 'Komentar Baru',
                    'desc' => (string) str($c->content ?? 'Komentar baru')->limit(60),
                    'time' => $c->created_at,
                ];
            });

            // Recent likes
            $recentLikes = Like::latest()->take(5)->get()->map(function ($l) {
                return [
                    'type' => 'Suka Baru',
                    'desc' => 'Seseorang menyukai sebuah media',
                    'time' => $l->created_at,
                ];
            });

            $activities = $activities
                ->merge($recentUsers)
                ->merge($recentMedias)
                ->merge($recentComments)
                ->merge($recentLikes)
                ->sortByDesc('time')
                ->take(8)
                ->values();

            $stats['activities'] = $activities;

            return view('admin.dashboard', compact('stats'));
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Dashboard Error: ' . $e->getMessage());
            
            // Return to dashboard with error message
            return redirect()->route('home')
                ->with('error', 'Terjadi kesalahan saat memuat dashboard. Silakan coba lagi.');
        }
    }
}
