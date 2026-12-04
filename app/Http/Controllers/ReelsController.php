<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reel;

class ReelsController extends Controller
{
    /**
     * Display the front index page.
     *
     * @return \Illuminate\View\View
     */
    public function reels()
    {
        $reels = Reel::where('is_active', true)
            ->where('approval_status', 'approved')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $likedReelIds = array_map('intval', (array) session('liked_reels', []));
        $savedReelIds = array_map('intval', (array) session('saved_reels', []));

        return view('reels.index', compact('reels', 'likedReelIds', 'savedReelIds'));
    }

    public function like(Request $request, Reel $reel)
    {
        abort_unless($reel->is_active && $reel->approval_status === 'approved', 404);

        $reelId = (int) $reel->id;
        $likedReelIds = array_map('intval', (array) $request->session()->get('liked_reels', []));
        $wasLiked = in_array($reelId, $likedReelIds, true);
        $shouldLike = $request->boolean('liked');

        if ($shouldLike && !$wasLiked) {
            $reel->increment('likes_count');
            $likedReelIds[] = $reelId;
        } elseif (!$shouldLike && $wasLiked) {
            Reel::whereKey($reelId)->where('likes_count', '>', 0)->decrement('likes_count');
            $likedReelIds = array_values(array_diff($likedReelIds, [$reelId]));
        }

        $request->session()->put('liked_reels', $likedReelIds);

        return response()->json([
            'liked' => $shouldLike,
            'likes_count' => (int) $reel->fresh()->likes_count,
        ]);
    }

    public function save(Request $request, Reel $reel)
    {
        abort_unless($reel->is_active && $reel->approval_status === 'approved', 404);

        $reelId = (int) $reel->id;
        $savedReelIds = array_map('intval', (array) $request->session()->get('saved_reels', []));
        $shouldSave = $request->boolean('saved');

        if ($shouldSave && !in_array($reelId, $savedReelIds, true)) {
            $savedReelIds[] = $reelId;
        } elseif (!$shouldSave) {
            $savedReelIds = array_values(array_diff($savedReelIds, [$reelId]));
        }

        $request->session()->put('saved_reels', $savedReelIds);

        return response()->json(['saved' => $shouldSave]);
    }
}
