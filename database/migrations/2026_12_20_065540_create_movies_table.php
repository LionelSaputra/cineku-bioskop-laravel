<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('genre');
            $table->integer('duration');
            $table->string('age_rating');
            $table->string('director');
            $table->string('cast');
            $table->string('studio');
            $table->integer('release_year');
            $table->integer('price');
            $table->text('synopsis');
            $table->string('poster');
            $table->boolean('is_now_playing')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
