<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'booking';
    protected $primaryKey = 'BookingID';
    public $timestamps = false;

    protected $fillable = [
        'RoomID', 'UserID', 'StartTime', 'EndTime', 'Status'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'UserID', 'id');
    }

    // specify ownerKey 'RoomID' to be explicit (matches your columns)
    public function room()
    {
        return $this->belongsTo(Room::class, 'RoomID', 'RoomID');
    }

    public function meeting()
    {
        return $this->hasOne(Meeting::class, 'BookingID', 'BookingID');
    }
}
