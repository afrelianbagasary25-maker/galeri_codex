<?php
namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index(Media $media)
    {
        $comments = $media->comments()->with('user:id,name')->latest()->get()->map(function($c){
            return [
                'id' => $c->id,
                'name' => $c->user?->name ?? 'User',
                'body' => $c->body,
                'created_at' => $c->created_at->diffForHumans(),
            ];
        });
        return response()->json($comments);
    }

    public function store(Request $request, Media $media)
    {
        $data = $request->validate([
            'body' => ['required','string','max:300']
        ]);
        
        $comment = Comment::create([
            'media_id' => $media->id,
            'user_id' => Auth::id(),
            'body'    => $data['body'],
        ]);
        
        $comment->load('user:id,name');
        
        return response()->json([
            'id' => $comment->id,
            'name' => $comment->user?->name ?? 'User',
            'body' => $comment->body,
            'created_at' => $comment->created_at->diffForHumans()
        ], 201);
    }
}
