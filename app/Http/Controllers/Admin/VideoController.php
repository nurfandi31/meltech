<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class VideoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Videos', [
            'videos' => Video::orderBy('sort')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $this->ensureSource($request, $data, null);

        $data['video_file'] = Media::store($request->file('video_file'), 'uploads/videos');
        $data['thumbnail'] = Media::store($request->file('thumbnail'), 'uploads/videos/thumbnails');

        Video::create($data);

        return back()->with('success', 'Video berhasil ditambahkan.');
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $data = $this->validated($request);

        $this->ensureSource($request, $data, $video);

        $data['video_file'] = Media::store($request->file('video_file'), 'uploads/videos', $video->video_file);
        $data['thumbnail'] = Media::store($request->file('thumbnail'), 'uploads/videos/thumbnails', $video->thumbnail);

        $video->update($data);

        return back()->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        Media::delete($video->video_file);
        Media::delete($video->thumbnail);
        $video->delete();

        return back()->with('success', 'Video berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'youtube_url' => ['nullable', 'url', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg,mov', 'max:51200'],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['boolean'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ]);

        if (array_key_exists('sort', $data) && $data['sort'] === null) {
            $data['sort'] = 0;
        }

        return $data;
    }

    protected function ensureSource(Request $request, array $data, ?Video $video): void
    {
        $hasYoutube = filled($data['youtube_url'] ?? null);
        $hasExistingFile = filled($video?->video_file);
        $hasNewFile = $request->hasFile('video_file');

        if (! $hasYoutube && ! $hasExistingFile && ! $hasNewFile) {
            throw ValidationException::withMessages([
                'youtube_url' => 'Isi URL YouTube atau unggah file video.',
            ]);
        }
    }
}
