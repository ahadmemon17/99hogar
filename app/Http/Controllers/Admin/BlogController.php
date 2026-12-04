<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\General;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BlogController extends Controller
{
    private const VIDEO_CHUNK_BYTES = 1024 * 1024;
    private const MAX_VIDEO_BYTES = 100 * 1024 * 1024;

    public function index()
    {
        $blogs = Blog::orderByDesc('created_at')->paginate(15);

        return view('admin/blogs/index', compact('blogs'));
    }

    public function create()
    {
        $blog = new Blog();

        return view('admin/blogs/form', compact('blog'));
    }

    public function uploadVideoChunk(Request $request)
    {
        $data = $request->validate([
            'upload_id' => 'required|uuid',
            'chunk_index' => 'required|integer|min:0|max:99',
            'total_chunks' => 'required|integer|min:1|max:100',
            'video_size' => 'required|integer|min:1|max:' . self::MAX_VIDEO_BYTES,
            'video_name' => 'required|string|max:255',
            'video_mime' => 'required|in:video/mp4,video/quicktime,video/webm',
            'chunk' => 'required|file|max:2048',
        ]);

        $expectedChunks = (int) ceil($data['video_size'] / self::VIDEO_CHUNK_BYTES);
        if ((int) $data['total_chunks'] !== $expectedChunks || (int) $data['chunk_index'] >= $expectedChunks) {
            throw ValidationException::withMessages(['chunk' => 'The video upload has invalid chunk details.']);
        }

        $expectedChunkSize = min(
            self::VIDEO_CHUNK_BYTES,
            $data['video_size'] - ((int) $data['chunk_index'] * self::VIDEO_CHUNK_BYTES)
        );
        $chunk = $request->file('chunk');
        if (!$chunk || $chunk->getSize() !== $expectedChunkSize) {
            throw ValidationException::withMessages(['chunk' => 'A video chunk is incomplete. Please retry the upload.']);
        }

        $uploadId = $data['upload_id'];
        $uploads = $request->session()->get('blog_video_uploads', []);
        $upload = $uploads[$uploadId] ?? null;

        if ((int) $data['chunk_index'] === 0 && $upload === null) {
            $upload = [
                'name' => basename($data['video_name']),
                'mime' => $data['video_mime'],
                'size' => (int) $data['video_size'],
                'total_chunks' => $expectedChunks,
                'next_chunk' => 0,
            ];
        }

        if (
            !$upload
            || $upload['size'] !== (int) $data['video_size']
            || $upload['mime'] !== $data['video_mime']
            || $upload['name'] !== basename($data['video_name'])
            || $upload['total_chunks'] !== $expectedChunks
        ) {
            throw ValidationException::withMessages(['chunk' => 'The video upload session expired. Please select the video again.']);
        }

        $chunkIndex = (int) $data['chunk_index'];
        $directory = 'blog-video-chunks/' . $uploadId;
        $disk = Storage::disk('local');
        $chunkPath = $directory . '/' . $chunkIndex . '.part';

        if ($chunkIndex === $upload['next_chunk'] - 1 && $disk->exists($chunkPath)) {
            return response()->json([
                'status' => 1,
                'uploaded_chunks' => $upload['next_chunk'],
                'total_chunks' => $expectedChunks,
            ]);
        }
        if ($chunkIndex !== $upload['next_chunk']) {
            throw ValidationException::withMessages(['chunk' => 'Video chunks arrived out of order. Please retry the upload.']);
        }

        $storedPath = $chunk->storeAs($directory, $chunkIndex . '.part', 'local');
        if (!$storedPath) {
            throw new RuntimeException('The video chunk could not be saved.');
        }

        $upload['next_chunk']++;
        $uploads[$uploadId] = $upload;
        $request->session()->put('blog_video_uploads', $uploads);

        return response()->json([
            'status' => 1,
            'uploaded_chunks' => $upload['next_chunk'],
            'total_chunks' => $expectedChunks,
        ]);
    }

    public function cancelVideoUpload(Request $request)
    {
        $data = $request->validate(['upload_id' => 'required|uuid']);
        $this->clearVideoUpload($request, $data['upload_id']);

        return response()->json(['status' => 1]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true));
        $blog = new Blog();

        $this->saveBlog($request, $blog, $data);

        return redirect()->route('admin/blog-list')->with('success', 'Blog post created successfully.');
    }

    public function edit(Blog $blog)
    {
        return view('admin/blogs/form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate($this->rules(false));
        $oldImage = $blog->image;
        $oldVideo = $blog->video;

        $this->saveBlog($request, $blog, $data);

        $general = new General();
        if ($request->hasFile('image')) {
            $general->deleteFile($oldImage, 'blog');
        }
        if ($request->hasFile('video') || $request->filled('video_upload_id')) {
            $general->deleteFile($oldVideo, 'blog');
        }

        return redirect()->route('admin/blog-list')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $image = $blog->image;
        $video = $blog->video;
        $blog->delete();

        $general = new General();
        $general->deleteFile($image, 'blog');
        $general->deleteFile($video, 'blog');

        return redirect()->route('admin/blog-list')->with('success', 'Blog post deleted successfully.');
    }

    private function rules(bool $requireImage): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => [$requireImage ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/webm|max:102400',
            'video_upload_id' => 'nullable|uuid',
        ];
    }

    private function saveBlog(Request $request, Blog $blog, array $data): void
    {
        $blog->title = $data['title'];
        $blog->description = $data['description'];

        $general = new General();
        if ($request->hasFile('image')) {
            $blog->image = $this->upload($request->file('image'), 'image', $general);
        }

        $uploadId = $data['video_upload_id'] ?? null;
        $assembledPath = null;
        try {
            $video = $uploadId
                ? $this->assembleVideoUpload($request, $uploadId, $assembledPath)
                : $request->file('video');
            if ($video) {
                $blog->video = $this->upload($video, 'video', $general);
            }
            $blog->save();
        } finally {
            if ($assembledPath && is_file($assembledPath)) {
                unlink($assembledPath);
            }
            if ($uploadId) {
                $this->clearVideoUpload($request, $uploadId);
            }
        }
    }

    private function assembleVideoUpload(Request $request, string $uploadId, ?string &$assembledPath): UploadedFile
    {
        $uploads = $request->session()->get('blog_video_uploads', []);
        $upload = $uploads[$uploadId] ?? null;
        if (!$upload || $upload['next_chunk'] !== $upload['total_chunks']) {
            throw ValidationException::withMessages(['video' => 'The video upload is incomplete. Please select it again and wait for the upload to finish.']);
        }

        $disk = Storage::disk('local');
        $directory = 'blog-video-chunks/' . $uploadId;
        $assembledPath = $disk->path($directory . '/assembled-video');
        $output = fopen($assembledPath, 'wb');
        if ($output === false) {
            throw new RuntimeException('The uploaded video could not be assembled.');
        }

        $bytesWritten = 0;
        try {
            for ($index = 0; $index < $upload['total_chunks']; $index++) {
                $chunkPath = $disk->path($directory . '/' . $index . '.part');
                $input = fopen($chunkPath, 'rb');
                if ($input === false) {
                    throw ValidationException::withMessages(['video' => 'A video chunk is missing. Please select the video again.']);
                }
                $copied = stream_copy_to_stream($input, $output);
                fclose($input);
                if ($copied === false) {
                    throw new RuntimeException('The uploaded video could not be assembled.');
                }
                $bytesWritten += $copied;
            }
        } finally {
            fclose($output);
        }

        if ($bytesWritten !== $upload['size']) {
            throw ValidationException::withMessages(['video' => 'The assembled video size does not match the uploaded file. Please select it again.']);
        }

        $detectedMime = (new \finfo(FILEINFO_MIME_TYPE))->file($assembledPath);
        if (!in_array($detectedMime, ['video/mp4', 'video/quicktime', 'video/webm'], true)) {
            throw ValidationException::withMessages(['video' => 'The uploaded file is not a supported video.']);
        }

        return new UploadedFile(
            $assembledPath,
            $upload['name'],
            $detectedMime,
            UPLOAD_ERR_OK,
            true
        );
    }

    private function clearVideoUpload(Request $request, string $uploadId): void
    {
        Storage::disk('local')->deleteDirectory('blog-video-chunks/' . $uploadId);
        $uploads = $request->session()->get('blog_video_uploads', []);
        unset($uploads[$uploadId]);
        $request->session()->put('blog_video_uploads', $uploads);
    }

    private function upload(UploadedFile $file, string $field, General $general): string
    {
        if ($field === 'video') {
            $mime = $file->getMimeType();
            $extension = [
                'video/mp4' => 'mp4',
                'video/quicktime' => 'mov',
                'video/webm' => 'webm',
            ][$mime] ?? null;

            if (!$extension) {
                throw ValidationException::withMessages(['video' => 'The uploaded file is not a supported video.']);
            }

            $safeName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.' . $extension;
            $file = new UploadedFile($file->getPathname(), $safeName, $mime, $file->getError(), true);
        }

        $result = $general->uploadFile($file, 'blog');
        if (!$result['status']) {
            throw ValidationException::withMessages([$field => $result['message']]);
        }

        return $result['file_name'];
    }
}
