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
        Schema::table('social_posts', function (Blueprint $table) {

            $table->unsignedInteger('attempts_count')
                  ->default(0)
                  ->after('status');

            $table->timestamp('last_attempt_at')
                  ->nullable()
                  ->after('attempts_count');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('social_posts', function (Blueprint $table) {
            $table->dropColumn([
                'attempts_count',
                'last_attempt_at'
            ]);
        });
    }
};
