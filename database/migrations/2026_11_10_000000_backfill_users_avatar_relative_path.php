<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Rewrite stored absolute avatar URLs to host-relative paths so a domain
     * change never invalidates existing rows.
     *
     * The query builder is used on purpose: the User avatar accessor returns the
     * default image for absolute URLs, so reading through the model would
     * overwrite real avatars. Only locally stored files (/storage/...) are
     * rewritten; external URLs, e.g. from social providers, are left untouched.
     */
    public function up(): void
    {
        DB::table('users')
            ->select(['id', 'avatar'])
            ->where('avatar', 'like', '%://%')
            ->chunkById(500, function ($users) {
                foreach ($users as $user) {
                    $path = User::imagePathFromUrl($user->avatar);

                    if (str_starts_with($path, '/storage/')) {
                        DB::table('users')->where('id', $user->id)->update(['avatar' => $path]);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: the original absolute URLs cannot be reconstructed.
    }
};
