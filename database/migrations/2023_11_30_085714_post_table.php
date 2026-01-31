<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 50);
            $table->string('email')->unique();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->increments('id');
            $table->foreignId('id_author')->references('id')->on('authors');
            $table->string('title', 50);
            $table->text('content', 1000);
            $table->timestamps();
        });

        Schema::create('comments', function (Blueprint $table){
            $table->foreignId('id_author')->references('id')->on('authors');
            $table->foreignId('id_post')->references('id')->on('posts');
            $table->text('content', 250);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('authors');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('comments');
    }
};
