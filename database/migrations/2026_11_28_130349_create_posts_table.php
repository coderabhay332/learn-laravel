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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();                                  // auto-increment primary key
            $table->foreignId('user_id')->constrained()->onDelete('cascade');  // belongs to a user
            $table->string('title');                        // varchar — short text
            $table->text('body');                           // text — long content
            $table->string('image')->nullable();            // optional image path
            $table->boolean('published')->default(false);   // draft by default
            $table->timestamps();                           // created_at, updated_at
           
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
