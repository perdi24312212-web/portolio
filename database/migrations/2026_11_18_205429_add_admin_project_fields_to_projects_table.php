<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('judul_proyek')->nullable()->after('id');
            $table->text('deskripsi')->nullable()->after('summary');
            $table->string('kategori')->nullable()->after('deskripsi');
            $table->text('teknologi')->nullable()->after('kategori');
            $table->string('gambar')->nullable()->after('thumbnail_url');
            $table->string('link_demo')->nullable()->after('demo_url');
            $table->string('link_github')->nullable()->after('github_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'judul_proyek', 'deskripsi', 'kategori', 'teknologi',
                'gambar', 'link_demo', 'link_github',
            ]);
        });
    }
};
