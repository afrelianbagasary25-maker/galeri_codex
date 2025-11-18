<?php
namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store(Media $media)
    {
        $user = Auth::user();
        $like = Like::firstOrCreate([
            'media_id' => $media->id,
            'user_id' => $user->id,
        ]);

        $count = Like::where('media_id', $media->id)->count();
        return response()->json(['liked' => true, 'count' => $count]);
    }

    public function destroy(Media $media)
    {
        $user = Auth::user();
        Like::where('media_id', $media->id)->where('user_id', $user->id)->delete();
        $count = Like::where('media_id', $media->id)->count();
        return response()->json(['liked' => false, 'count' => $count]);
    }
}
