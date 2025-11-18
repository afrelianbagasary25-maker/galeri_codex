<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories

     */
    public function index()
    {
        try {
            $categories = Kategori::withCount('media')
                ->orderBy('created_at', 'desc')
                ->paginate(6);
            return view('admin.categories.index', compact('categories'));
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Error mengambil data kategori: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new category
     * GET /admin/categories/create
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category in storage
     * POST /admin/categories
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'description' => 'nullable|string|max:500',
                'status' => 'nullable|in:aktif,tidak_aktif',
            ], [
                'name.required' => 'Nama kategori wajib diisi',
                'name.max' => 'Nama kategori maksimal 100 karakter',
                'description.max' => 'Deskripsi maksimal 500 karakter',
            ]);

            // Insert langsung ke database
            $id = \DB::table('kategoris')->insertGetId([
                'nama' => $validated['name'],
                'deskripsi' => $validated['description'] ?? null,
                'status' => $validated['status'] ?? 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Clear cache
            Cache::forget('kategoris_dropdown');

            // Always return JSON
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan',
            ], 201)->header('Cache-Control', 'no-cache, no-store, must-revalidate');
        } catch (\Exception $e) {
            \Log::error('Category store error: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified category
     * GET /admin/categories/{category}
     */
    public function show(Kategori $category)
    {
        try {
            $category->load('media');
            $mediaCount = $category->media()->count();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $category->id,
                    'nama' => $category->nama,
                    'deskripsi' => $category->deskripsi,
                    'status' => $category->status,
                    'icon' => $category->icon,
                    'media_count' => $mediaCount,
                    'created_at' => $category->created_at->format('d M Y H:i'),
                    'updated_at' => $category->updated_at->format('d M Y H:i'),
                ]
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error mengambil data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified category
     * GET /admin/categories/{category}/edit
     */
    public function edit(Kategori $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified category in storage
     * PUT /admin/categories/{category}
     */
    public function update(Request $request, $category)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'description' => 'nullable|string|max:500',
                'status' => 'nullable|in:aktif,tidak_aktif',
            ], [
                'name.required' => 'Nama kategori wajib diisi',
                'name.max' => 'Nama kategori maksimal 100 karakter',
                'description.max' => 'Deskripsi maksimal 500 karakter',
            ]);

            // Update langsung ke database
            \DB::table('kategoris')->where('id', $category)->update([
                'nama' => $validated['name'],
                'deskripsi' => $validated['description'] ?? null,
                'status' => $validated['status'] ?? 'aktif',
                'updated_at' => now(),
            ]);

            // Clear cache
            Cache::forget('kategoris_dropdown');

            // Always return JSON for AJAX
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diperbarui',
            ])->header('Cache-Control', 'no-cache, no-store, must-revalidate');
        } catch (\Exception $e) {
            \Log::error('Category update error: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified category from storage
     * DELETE /admin/categories/{category}
     */
    public function destroy(Request $request, $category)
    {
        try {
            // Set kategori_id media menjadi null (jika ada)
            \DB::table('media')->where('kategori_id', $category)->update(['kategori_id' => null]);

            // Hapus kategori
            \DB::table('kategoris')->where('id', $category)->delete();

            // Clear cache
            Cache::forget('kategoris_dropdown');

            // Always return JSON
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus'
            ])->header('Cache-Control', 'no-cache, no-store, must-revalidate');
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore the specified category (soft delete)
     * POST /admin/categories/{category}/restore
     */
    public function restore(Kategori $category)
    {
        try {
            if (method_exists($category, 'restore')) {
                $category->restore();
                return response()->json([
                    'success' => true,
                    'message' => 'Kategori berhasil dipulihkan'
                ]);
            }
            return response()->json([
                'error' => true,
                'message' => 'Kategori tidak bisa dipulihkan'
            ], 400);
        } catch (QueryException $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error database: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete categories
     * POST /admin/categories/bulk-delete
     */
    public function bulkDelete(Request $request)
    {
        try {
            $validated = $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'required|integer|exists:kategoris,id',
            ]);

            $deleted = Kategori::whereIn('id', $validated['ids'])->delete();

            return response()->json([
                'success' => true,
                'message' => "{$deleted} kategori berhasil dihapus"
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error database: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Change status of category
     * PATCH /admin/categories/{category}/status
     */
    public function changeStatus(Request $request, Kategori $category)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:aktif,tidak_aktif',
            ]);

            $category->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'Status kategori berhasil diubah',
                'data' => $category
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error database: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search categories
     * GET /admin/categories/search
     */
    public function search(Request $request)
    {
        try {
            $query = $request->get('q', '');
            
            $categories = Kategori::where('nama', 'like', "%{$query}%")
                ->orWhere('deskripsi', 'like', "%{$query}%")
                ->withCount('media')
                ->limit(10)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'error' => true,
                'message' => 'Error database: ' . $e->getMessage()
            ], 500);
        }
    }
}
