<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\General;
use App\Http\Controllers\Controller;
use App\Models\Reel;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class ReelsController extends Controller
{
    public function index()
    {
        $reels = Reel::with('user')->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin/reels/index', compact('reels'));
    }

    public function create()
    {
        $reel = new Reel();

        return view('admin/reels/form', compact('reel'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $general = new General();

        $reel = new Reel();
        $reel->fill($this->attributes($data));
        $reel->video_path = $this->upload($request->file('video'), 'reels', 'video', $general);
        if ($request->hasFile('poster')) {
            $reel->poster_path = $this->upload($request->file('poster'), 'reel-posters', 'poster', $general);
        }

        // Admin-created reels should be instantly approved and visible on the public feed.
        $reel->is_active = true;
        $reel->approval_status = 'approved';
        $reel->save();

        return redirect()->route('admin/reels')->with('success', 'Reel created successfully.');
    }

    public function edit(Reel $reel)
    {
        return view('admin/reels/form', compact('reel'));
    }

    public function view(Reel $reel)
    {
        $reel->load('user');

        return view('admin/reels/view', compact('reel'));
    }

    public function approve(Reel $reel)
    {
        $reel->approval_status = 'approved';
        $reel->is_active = true;
        $reel->save();

        return redirect()->route('admin/reels/view', $reel)->with('success', 'Reel approved and published.');
    }

    public function reject(Reel $reel)
    {
        $reel->approval_status = 'rejected';
        $reel->is_active = false;
        $reel->save();

        return redirect()->route('admin/reels/view', $reel)->with('success', 'Reel rejected and kept off the public feed.');
    }

    public function update(Request $request, Reel $reel)
    {
        $data = $request->validate($this->rules(false));
        $general = new General();
        $oldVideo = $reel->video_path;
        $oldPoster = $reel->poster_path;

        $reel->fill($this->attributes($data));
        if ($request->hasFile('video')) {
            $reel->video_path = $this->upload($request->file('video'), 'reels', 'video', $general);
        }
        if ($request->hasFile('poster')) {
            $reel->poster_path = $this->upload($request->file('poster'), 'reel-posters', 'poster', $general);
        }
        if ($reel->is_active) {
            $reel->approval_status = 'approved';
        } elseif ($reel->approval_status === 'approved') {
            $reel->approval_status = 'rejected';
        }
        $reel->save();

        if ($request->hasFile('video')) {
            $general->deleteFile($oldVideo, 'reels');
        }
        if ($request->hasFile('poster')) {
            $general->deleteFile($oldPoster, 'reel-posters');
        }

        return redirect()->route('admin/reels')->with('success', 'Reel updated successfully.');
    }

    public function destroy(Reel $reel)
    {
        $general = new General();
        $general->deleteFile($reel->video_path, 'reels');
        $general->deleteFile($reel->poster_path, 'reel-posters');
        $reel->delete();

        return redirect()->route('admin/reels')->with('success', 'Reel deleted successfully.');
    }

    private function rules(bool $requireVideo): array
    {
        return [
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string|max:2000',
            'agent_name' => 'nullable|string|max:255',
            'price' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'property_url' => 'nullable|url|max:2048',
            'video' => [$requireVideo ? 'required' : 'nullable', 'file', 'mimetypes:video/mp4,video/quicktime,video/webm', 'max:2048'],
            'poster' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'likes_count' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }

    private function attributes(array $data): array
    {
        return [
            'title' => $data['title'],
            'caption' => $data['caption'] ?? null,
            'agent_name' => $data['agent_name'] ?? null,
            'price' => $data['price'] ?? null,
            'location' => $data['location'] ?? null,
            'property_url' => $data['property_url'] ?? null,
            'likes_count' => $data['likes_count'] ?? 0,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? false,
        ];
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