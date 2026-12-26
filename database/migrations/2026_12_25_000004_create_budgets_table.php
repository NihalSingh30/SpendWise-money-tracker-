<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            // Bulan dan tahun kosong berarti budget pokok.
            $table->unsignedTinyInteger('month')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'month', 'year']);
        });

        // Unique di atas tidak berlaku untuk nilai kosong, jadi budget pokok dijaga index ini.
        DB::statement('CREATE UNIQUE INDEX budgets_user_id_default_unique ON budgets (user_id) WHERE month IS NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
