<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingsHistory extends Model
{
    use HasFactory;

    protected $table = 'bookings_history';
    protected $primaryKey = 'BookingID';
    public $incrementing = false; // Since we're using the original BookingID
    public $timestamps = false;

    protected $fillable = [
        'BookingID', 'RoomID', 'UserID', 'StartTime', 'EndTime', 'Status'
    ];

    // Relationship: BookingHistory belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'id');
    }

    // Relationship: BookingHistory belongs to a Room
    public function room()
    {
        return $this->belongsTo(Room::class, 'RoomID', 'RoomID');
    }
}