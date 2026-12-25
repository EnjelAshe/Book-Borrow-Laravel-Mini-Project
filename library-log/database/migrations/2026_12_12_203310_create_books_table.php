<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();
            $table->string('category')->nullable();
            $table->integer('copies_available')->default(1);
            $table->timestamps();
        });

        DB::statement(
            'ALTER TABLE books ADD CONSTRAINT books_copies_available_non_negative CHECK (copies_available >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};