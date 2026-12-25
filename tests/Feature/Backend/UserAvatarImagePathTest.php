<?php

namespace Tests\Feature\Backend;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserAvatarImagePathTest extends TestCase
{
    use RefreshDatabase;

    public function test_image_path_from_url_strips_scheme_and_host(): void
    {
        $this->assertSame(
            '/users/7/avatar.jpg',
            User::imagePathFromUrl('https://example.com/users/7/avatar.jpg')
        );
    }

    public function test_media_url_is_reduced_to_a_host_relative_avatar_path(): void
    {
        Storage::fake('media');

        $user = User::factory()->create();

        $media = $user->addMedia(UploadedFile::fake()->image('avatar.jpg'))
            ->toMediaCollection('users');

        $user->update(['avatar' => User::imagePathFromUrl($media->getUrl())]);
        $user->refresh();

        $storedAvatar = $user->getRawOriginal('avatar');

        $this->assertNotEmpty($storedAvatar);
        $this->assertStringNotContainsString('://', $storedAvatar);
        $this->assertSame(parse_url($media->getUrl(), PHP_URL_PATH), $storedAvatar);
    }

    public function test_backfill_migration_only_rewrites_locally_stored_avatar_urls(): void
    {
        $local = User::factory()->create(['avatar' => 'https://old.example.com/storage/media/9/real.jpg']);
        $external = User::factory()->create(['avatar' => 'https://lh3.example.com/a/photo.jpg']);
        $relative = User::factory()->create(['avatar' => '/storage/media/3/current.jpg']);
        $trashed = User::factory()->create(['avatar' => 'https://old.example.com/storage/media/5/trashed.jpg']);
        $trashed->delete();

        $migration = require database_path('migrations/2026_11_10_000000_backfill_users_avatar_relative_path.php');
        $migration->up();

        $this->assertDatabaseHas('users', ['id' => $local->id, 'avatar' => '/storage/media/9/real.jpg']);
        $this->assertDatabaseHas('users', ['id' => $external->id, 'avatar' => 'https://lh3.example.com/a/photo.jpg']);
        $this->assertDatabaseHas('users', ['id' => $relative->id, 'avatar' => '/storage/media/3/current.jpg']);
        $this->assertDatabaseHas('users', ['id' => $trashed->id, 'avatar' => '/storage/media/5/trashed.jpg']);
    }
}
