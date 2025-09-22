<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements_views', function (Blueprint $table) {
            $table->id();
            $table->integer('announcement_id');
            $table->integer('user_id');
            $table->tinyInteger('viewed'); // no default, set in code
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements_views');
    }
};
