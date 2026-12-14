<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('groups', function (Blueprint $table) {
        $table->id('id_groups');

        $table->unsignedBigInteger('id_games');
        $table->unsignedBigInteger('id_creator');

        $table->string('name', 100);
        $table->text('description')->nullable();
        $table->string('cover_images')->nullable();

        $table->enum('privacy', ['public', 'private'])
              ->default('public');

        $table->timestamps();

        $table->foreign('id_games')
              ->references('id_games')
              ->on('games')
              ->onDelete('restrict')
              ->onUpdate('cascade');

        $table->foreign('id_creator')
              ->references('id_users')
              ->on('users')
              ->onDelete('cascade')
              ->onUpdate('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('groups');
}
};