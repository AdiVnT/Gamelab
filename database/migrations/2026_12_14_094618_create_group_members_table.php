<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('group_members', function (Blueprint $table) {
        $table->id('id_group_members');

        $table->unsignedBigInteger('id_groups');
        $table->unsignedBigInteger('id_users');

        $table->enum('role', ['owner', 'admin', 'member'])
              ->default('member');

        $table->enum('status', ['pending', 'approved', 'rejected'])
              ->default('pending');

        $table->timestamps();

        $table->unique(['id_groups', 'id_users'], 'uq_group_member');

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
    Schema::dropIfExists('group_members');
}
};