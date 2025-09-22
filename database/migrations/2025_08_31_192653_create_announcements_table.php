<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id(); // id
            $table->string('title');
            $table->text('content');
            $table->integer('created_by'); // admin user id
            $table->enum('target_audience', ['Admin', 'Guest', 'Employee', 'All']); // target audience
            $table->timestamp('created_at')->useCurrent(); // when announcement was made
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
