<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('group_posts', function (Blueprint $table) {
        $table->id('id_group_posts');

        $table->unsignedBigInteger('id_groups');
        $table->unsignedBigInteger('id_users');

        $table->text('content');
        $table->string('image')->nullable();

        $table->enum('status', ['pending', 'approved', 'rejected'])
              ->default('approved');

        $table->timestamps();

        $table->foreign('id_groups')
              ->references('id_groups')
              ->on('groups')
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
    Schema::dropIfExists('group_posts');
}
};