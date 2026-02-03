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
        Schema::table('social_pages', function (Blueprint $table) {
            // 1️⃣ agregar user_id
            if (!Schema::hasColumn('social_pages', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('id')
                    ->nullable()
                    ->constrained()
                    ->cascadeOnDelete();
            }

            // 2️⃣ renombrar platform → provider (más limpio y consistente)
            if (Schema::hasColumn('social_pages', 'platform')) {
                $table->renameColumn('platform', 'provider');
            }

            // 3️⃣ (opcional luego) index para performance
            $table->index(['user_id', 'provider']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
