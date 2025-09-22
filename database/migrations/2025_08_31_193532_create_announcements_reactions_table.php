<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements_reactions', function (Blueprint $table) {
            $table->id(); // id of the reaction entry
            $table->integer('announcement_id'); // related announcement
            $table->integer('user_id'); // who reacted
            $table->enum('reaction_type', ['like', 'dislike', 'love', 'haha', 'wow', 'sad', 'angry']); // type of reaction
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements_reactions');
    }
};
