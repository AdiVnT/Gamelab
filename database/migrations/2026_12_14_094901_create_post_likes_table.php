<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('post_likes', function (Blueprint $table) {
        $table->id('id_post_likes');

        $table->unsignedBigInteger('id_group_posts');
        $table->unsignedBigInteger('id_users');

        $table->timestamps();

        $table->unique(
            ['id_group_posts', 'id_users'],
            'uq_post_like'
        );

        $table->foreign('id_group_posts')
              ->references('id_group_posts')
              ->on('group_posts')
              ->onDelete('cascade')
              ->onUpdate('cascade');

        $table->foreign('id_users')
              ->references('id_users')
              ->on('users')
              ->onDelete('cascade')
              ->onUpdate('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('post_likes');
}
};