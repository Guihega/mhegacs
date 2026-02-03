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
        Schema::create('social_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('social_page_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('network'); // facebook, instagram, etc

            $table->text('message');

            $table->enum('status', [
                'pending',
                'published',
                'failed'
            ])->default('pending');

            $table->string('external_id')->nullable();

            $table->json('api_response')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            // índices útiles para historial y métricas
            $table->index('network');
            $table->index('status');
            $table->index('published_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_posts');
    }
};
