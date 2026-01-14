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
        Schema::create('shorts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('youtube_video_id', 20);
            $table->string('youtube_channel_name');
            $table->string('thumbnail_url');
            $table->unsignedSmallInteger('duration_seconds');
            $table->enum('orientation', ['vertical'])->default('vertical');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();

            // Indexes for optimized queries
            $table->index(['category_id', 'status']);
            $table->index(['duration_seconds', 'orientation']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shorts');
    }
};
