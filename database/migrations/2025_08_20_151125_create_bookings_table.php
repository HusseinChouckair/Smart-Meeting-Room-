<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id('BookingID'); // Primary key, auto-increment
            $table->foreign('UserID')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('RoomID')->references('RoomID')->on('rooms')->onDelete('cascade');
            $table->timestamp('StartTime')->nullable();
            $table->timestamp('EndTime')->nullable();
            $table->enum('Status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->timestamps();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
