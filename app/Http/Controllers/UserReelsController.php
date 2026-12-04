<?php

namespace App\Http\Controllers;

use App\Helpers\General;
use App\Models\Reel;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class UserReelsController extends Controller
{ 
    public function index()
    {
        $reels = Reel::where('user_id', auth()->id())
            ->orderByDesc('id')
            ->get();

        return view('site.my-reels', compact('reels'));
    }

    public function edit(Reel $reel)
    {
        abort_unless((int) $reel->user_id === (int) auth()->id(), 404);

        $reels = Reel::where('user_id', auth()->id())
            ->orderByDesc('id')
            ->get();

        return view('site.my-reels', [
            'reels' => $reels,
            'editingReel' => $reel,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string|max:2000',
            'price' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'property_url' => 'nullable|url|max:2048',
            'video' => ['required', 'file', 'mimetypes:video/mp4,video/quicktime,video/webm', 'max:2048'],
            'poster' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $general = new General();
        $videoPath = $this->upload($request->file('video'), 'reels', 'video', $general);
        $posterPath = null;

        if ($request->hasFile('poster')) {
            $posterPath = $this->upload($request->file('poster'), 'reel-posters', 'poster', $general);
        }

        $user = auth()->user();
        $agentName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));

        Reel::create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'video_path' => $videoPath,
            'poster_path' => $posterPath,
            'agent_name' => $agentName !== '' ? $agentName : $user->email,
            'price' => $data['price'] ?? null,
            'location' => $data['location'] ?? null,
            'property_url' => $data['property_url'] ?? null,
            'likes_count' => 0,
            'sort_order' => 0,
            'is_active' => false,
            'approval_status' => 'pending',
        ]);

        return redirect()->route('my-reels')->with('success', 'Reel submitted. It will appear publicly after admin approval.');
    }

    public function update(Request $request, Reel $reel)
    {
        abort_unless((int) $reel->user_id === (int) auth()->id(), 404);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string|max:2000',
            'price' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'property_url' => 'nullable|url|max:2048',
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/quicktime,video/webm', 'max:2048'],
            'poster' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $general = new General();
        $oldVideoPath = $reel->video_path;
        $oldPosterPath = $reel->poster_path;

        if ($request->hasFile('video')) {
            $reel->video_path = $this->upload($request->file('video'), 'reels', 'video', $general);
        }
        if ($request->hasFile('poster')) {
            $reel->poster_path = $this->upload($request->file('poster'), 'reel-posters', 'poster', $general);
        }

        $reel->fill([
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'price' => $data['price'] ?? null,
            'location' => $data['location'] ?? null,
            'property_url' => $data['property_url'] ?? null,
            'is_active' => false,
            'approval_status' => 'pending',
        ]);
        $reel->save();

        if ($oldVideoPath !== $reel->video_path) {
            $general->deleteFile($oldVideoPath, 'reels');
        }
        if ($oldPosterPath && $oldPosterPath !== $reel->poster_path) {
            $general->deleteFile($oldPosterPath, 'reel-posters');
        }

        return redirect()->route('my-reels')->with('success', 'Your reel was updated and sent for review.');
    }

    public function destroy(Reel $reel)
    {
        abort_unless((int) $reel->user_id === (int) auth()->id(), 404);

        $general = new General();
        $general->deleteFile($reel->video_path, 'reels');
        $general->deleteFile($reel->poster_path, 'reel-posters');
        $reel->delete();

        return redirect()->route('my-reels')->with('success', 'Your reel was deleted.');
    }

    private function upload(UploadedFile $file, string $type, string $field, General $general): string
    {
        $result = $general->uploadFile($file, $type);
        if (!$result['status']) {
            throw ValidationException::withMessages([$field => $result['message']]);
        }

        return $result['file_name'];
    }
}