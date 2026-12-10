<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::table('site_contents')->upsert(
            [['section_key' => 'who_we_are', ...config('about-benew'), 'created_at' => now(), 'updated_at' => now()]],
            ['section_key'],
            ['title_en', 'title_ar', 'subtitle_en', 'subtitle_ar', 'body_en', 'body_ar', 'updated_at']
        );
    }

    public function down(): void
    {
        // Previous About text could be customized in the dashboard.
    }
};
