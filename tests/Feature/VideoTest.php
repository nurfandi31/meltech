<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use App\Support\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VideoTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::firstOrCreate(
            ['username' => 'admin-test'],
            [
                'name' => 'Admin Test',
                'email' => 'admin-test@example.com',
                'password' => 'password',
                'role' => 'admin',
                'is_active' => true,
            ],
        );
    }

    public function test_admin_can_add_video_from_social_media_url(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Reel proyek',
                'description' => 'Dokumentasi singkat.',
                'video_url' => 'https://www.instagram.com/reel/C8abcDEF123/',
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();

        $this->assertSame('instagram', $video->provider);
        $this->assertSame('Instagram', $video->provider_label);
        $this->assertStringContainsString('instagram.com/reel/C8abcDEF123/embed', $video->embed_url);
    }

    public function test_admin_can_add_video_from_youtube_url(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Video YouTube',
                'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();

        $this->assertSame('youtube', $video->provider);
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0', $video->embed_url);
        $this->assertSame('https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $video->thumbnail_url);
    }

    public function test_admin_can_upload_video_from_local_device(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('dokumentasi-proyek.mp4', 2048, 'video/mp4');

        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Upload lokal',
                'video_file' => $file,
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();

        $this->assertNotNull($video->video_file);
        Storage::disk('public')->assertExists($video->video_file);
        $this->assertSame('file', $video->provider);
        $this->assertStringContainsString($video->video_file, $video->playback_url);
    }

    public function test_video_requires_a_url_or_uploaded_file(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Tanpa sumber',
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertSessionHasErrors('video_url');

        $this->assertSame(0, Video::count());
    }

    public function test_landing_page_only_shows_published_videos(): void
    {
        Video::create([
            'title' => 'Video tampil di beranda',
            'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'is_published' => true,
            'sort' => 1,
        ]);

        Video::create([
            'title' => 'Video draf tersembunyi',
            'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'is_published' => false,
            'sort' => 2,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Video tampil di beranda')
            ->assertDontSee('Video draf tersembunyi');
    }

    public function test_landing_page_renders_uploaded_video_url(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('video-beranda.mp4', 1024, 'video/mp4');

        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Video upload di beranda',
                'video_file' => $file,
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee('Video upload di beranda')
            ->assertSee(basename($video->video_file));
    }

    public function test_admin_video_page_renders_video_props(): void
    {
        Video::create([
            'title' => 'Video di panel admin',
            'video_url' => 'https://www.instagram.com/reel/C8abcDEF123/',
            'is_published' => true,
            'sort' => 1,
        ]);

        $this->actingAs($this->admin())
            ->get('/admin/videos')
            ->assertOk()
            ->assertSee('Video di panel admin')
            ->assertSee('instagram');
    }

    public function test_invalid_video_url_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'URL tidak valid',
                'video_url' => 'bukan-url-video',
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertSessionHasErrors('video_url');

        $this->assertSame(0, Video::count());
    }

    public function test_whitespace_video_url_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'URL kosong',
                'video_url' => '   ',
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertSessionHasErrors('video_url');

        $this->assertSame(0, Video::count());
    }

    public function test_uppercase_scheme_and_vimeo_channel_url_are_supported(): void
    {
        $youtube = new Video(['video_url' => 'HTTPS://youtu.be/dQw4w9WgXcQ']);
        $vimeo = new Video(['video_url' => 'https://vimeo.com/channels/staffpicks/76979871']);

        $this->assertSame('youtube', $youtube->provider);
        $this->assertSame('vimeo', $vimeo->provider);
        $this->assertStringContainsString('player.vimeo.com/video/76979871', $vimeo->embed_url);
    }

    public function test_direct_video_url_takes_precedence_over_existing_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('lama.mp4', 1024, 'video/mp4');

        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Video dengan file',
                'video_file' => $file,
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();
        $directUrl = 'https://cdn.example.com/video-baru.mp4';

        $this->actingAs($this->admin())
            ->put("/admin/videos/{$video->id}", [
                'title' => 'Video dengan link langsung',
                'video_url' => $directUrl,
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video->refresh();

        $this->assertSame('file', $video->provider);
        $this->assertSame($directUrl, $video->playback_url);
        $this->assertSame($directUrl, $video->watch_url);
    }

    public function test_admin_can_replace_uploaded_video_and_remove_old_file(): void
    {
        Storage::fake('public');

        $oldFile = UploadedFile::fake()->create('lama.mp4', 1024, 'video/mp4');

        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Video lama',
                'video_file' => $oldFile,
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();
        $oldPath = $video->video_file;

        $newFile = UploadedFile::fake()->create('baru.mp4', 2048, 'video/mp4');

        $this->actingAs($this->admin())
            ->put("/admin/videos/{$video->id}", [
                'title' => 'Video baru',
                'video_file' => $newFile,
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video->refresh();

        $this->assertNotSame($oldPath, $video->video_file);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($video->video_file);
    }

    public function test_media_store_never_keeps_unsafe_extensions(): void
    {
        Storage::fake('public');

        $video = UploadedFile::fake()->create('shell.php', 1024, 'video/mp4');
        $thumbnail = UploadedFile::fake()->image('thumb.php');

        $videoPath = Media::store($video, 'uploads/videos');
        $thumbnailPath = Media::store($thumbnail, 'uploads/videos/thumbnails');

        $this->assertStringNotContainsString('.php', $videoPath);
        $this->assertStringNotContainsString('.php', $thumbnailPath);
        $this->assertMatchesRegularExpression('/\.(mp4|bin)$/', $videoPath);
        Storage::disk('public')->assertExists($videoPath);
        Storage::disk('public')->assertExists($thumbnailPath);
    }

    public function test_admin_can_unpublish_video_from_landing_page(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Video akan disembunyikan',
                'video_url' => 'https://youtu.be/dQw4w9WgXcQ',
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();

        $this->actingAs($this->admin())
            ->put("/admin/videos/{$video->id}", [
                'title' => $video->title,
                'video_url' => $video->video_url,
                'is_published' => false,
                'sort' => 1,
            ])
            ->assertRedirect();

        $this->assertFalse($video->refresh()->is_published);
        $this->get('/')->assertOk()->assertDontSee('Video akan disembunyikan');
    }

    public function test_admin_can_delete_video_with_its_files(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('hapus.mp4', 1024, 'video/mp4');
        $thumbnail = UploadedFile::fake()->image('thumb.jpg');

        $this->actingAs($this->admin())
            ->post('/admin/videos', [
                'title' => 'Video untuk dihapus',
                'video_file' => $file,
                'thumbnail' => $thumbnail,
                'is_published' => true,
                'sort' => 1,
            ])
            ->assertRedirect();

        $video = Video::firstOrFail();
        $videoPath = $video->video_file;
        $thumbnailPath = $video->thumbnail;

        $this->actingAs($this->admin())
            ->delete("/admin/videos/{$video->id}")
            ->assertRedirect();

        $this->assertSame(0, Video::count());
        Storage::disk('public')->assertMissing($videoPath);
        Storage::disk('public')->assertMissing($thumbnailPath);
    }
}
