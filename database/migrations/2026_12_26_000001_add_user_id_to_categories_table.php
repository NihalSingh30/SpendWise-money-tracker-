<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->dropUnique(['name', 'type']);
        });

        DB::statement('CREATE UNIQUE INDEX categories_default_name_unique ON categories (type, LOWER(name)) WHERE user_id IS NULL');
        DB::statement('CREATE UNIQUE INDEX categories_user_name_unique ON categories (user_id, type, LOWER(name)) WHERE user_id IS NOT NULL');
    }

    public function down(): void
    {
        if (DB::table('categories')->whereNotNull('user_id')->exists()) {
            throw new RuntimeException('Masih ada kategori pribadi, jadi migration ini tidak bisa dibatalkan.');
        }

        DB::statement('DROP INDEX categories_default_name_unique');
        DB::statement('DROP INDEX categories_user_name_unique');

        Schema::table('categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->unique(['name', 'type']);
        });
    }
};
