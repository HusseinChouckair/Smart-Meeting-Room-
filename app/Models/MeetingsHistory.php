<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingsHistory extends Model
{
    use HasFactory;

    protected $table = 'meetings_history';
    protected $primaryKey = 'MeetingID';
    public $incrementing = false; // Since we're using the original MeetingID
    public $timestamps = false;

    protected $fillable = [
        'MeetingID', 'Title', 'Agenda', 'BookingID'
    ];

    // Relationship: MeetingHistory belongs to a BookingHistory
    public function booking()
    {
        return $this->belongsTo(BookingsHistory::class, 'BookingID', 'BookingID');
    }
}