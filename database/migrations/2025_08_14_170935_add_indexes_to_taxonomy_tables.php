<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index('name');
            $table->index('is_active');
        });

        Schema::table('keywords', function (Blueprint $table) {
            $table->index('name');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->index('author_id');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['is_active']);
        });

        Schema::table('keywords', function (Blueprint $table) {
            $table->dropIndex(['name']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['author_id']);
        });
    }
};

