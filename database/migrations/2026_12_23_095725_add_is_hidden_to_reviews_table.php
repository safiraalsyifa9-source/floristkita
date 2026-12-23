<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('reviews', 'is_hidden')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->boolean('is_hidden')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reviews', 'is_hidden')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropColumn('is_hidden');
            });
        }
    }
};