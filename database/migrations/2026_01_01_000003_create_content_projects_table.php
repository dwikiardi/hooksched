<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('source_type', ['prompt', 'url', 'youtube_transcript']);
            $table->text('source_input');
            $table->json('generated_script')->nullable();
            $table->enum('video_status', ['none', 'queued', 'rendering', 'completed', 'failed'])->default('none');
            $table->string('video_r2_key')->nullable();
            $table->unsignedInteger('video_duration_sec')->nullable();
            $table->text('error_log')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'video_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_projects');
    }
};
