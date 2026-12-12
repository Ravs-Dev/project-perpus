<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('books', 'lokasi_rak')) {
            Schema::table('books', function (Blueprint $table) {
                $table->dropColumn('lokasi_rak');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('books', 'lokasi_rak')) {
            Schema::table('books', function (Blueprint $table) {
                $table->string('lokasi_rak')->default('Umum');
            });
        }
    }
};
