<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meeting', function (Blueprint $table) {
            $table->id('MeetingID');
            $table->string('Title', 255);
            $table->text('Agenda')->nullable();
            $table->unsignedBigInteger('BookingID');
            $table->timestamps();

            $table->foreign('BookingID')->references('id')->on('bookings')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting');
    }
};
