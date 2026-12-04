<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('plan_tier', ['trial', 'starter', 'pro', 'agency'])->default('trial');
            $table->unsignedInteger('video_credits')->default(3);
            $table->unsignedInteger('text_credits')->default(20);
            $table->string('lemon_customer_id')->nullable()->index();
            $table->timestamp('subscription_ends_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
