<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendees', function (Blueprint $table) {
        $table->id('AttendeeID');
        $table->unsignedBigInteger('UserID');
        $table->unsignedBigInteger('MeetingID');
        $table->timestamps();

        $table->foreign('UserID')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('MeetingID')->references('MeetingID')->on('meetings')->onDelete('cascade');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('attendees');
    }
};
