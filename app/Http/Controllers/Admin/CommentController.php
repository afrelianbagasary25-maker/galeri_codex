<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Media;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Tampilkan daftar komentar dengan filter sederhana.
     */
    public function index(Request $request)
    {
        $mediaId = $request->get('media_id');
        $search  = $request->get('q');

        $query = Comment::with(['media:id,judul','user:id,name'])
            ->latest();

        if ($mediaId) {
            $query->where('media_id', $mediaId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('body', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $comments = $query->paginate(15)->withQueryString();

        // Untuk dropdown filter media
        $medias = Media::orderBy('created_at', 'desc')
            ->limit(50)
            ->get(['id', 'judul']);

        return view('admin.comments.index', compact('comments', 'medias', 'mediaId', 'search'));
    }

    /**
     * Hapus komentar.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
