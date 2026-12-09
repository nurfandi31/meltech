<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('videos', 'youtube_url') && ! Schema::hasColumn('videos', 'video_url')) {
            Schema::table('videos', function (Blueprint $table) {
                $table->renameColumn('youtube_url', 'video_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('videos', 'video_url') && ! Schema::hasColumn('videos', 'youtube_url')) {
            Schema::table('videos', function (Blueprint $table) {
                $table->renameColumn('video_url', 'youtube_url');
            });
        }
    }
};
