<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('news', function (Blueprint $table) {
        $table->id('id_news');

        $table->unsignedBigInteger('id_games');
        $table->unsignedBigInteger('id_author');

        $table->string('title');
        $table->string('slug')->unique();
        $table->string('thumbnail')->nullable();
        $table->longText('content');

        $table->enum('status', ['draft', 'published'])
              ->default('draft');

        $table->timestamps();

        $table->foreign('id_games')
              ->references('id_games')
              ->on('games')
              ->onDelete('restrict')
              ->onUpdate('cascade');

        $table->foreign('id_author')
              ->references('id_users')
              ->on('users')
              ->onDelete('restrict')
              ->onUpdate('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('news');
}
};