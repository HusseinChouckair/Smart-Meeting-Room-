<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    use HasFactory;

    protected $table = 'meeting';
    protected $primaryKey = 'MeetingID';
    public $timestamps = false;

    protected $fillable = [
        'Title',
        'Agenda',
        'BookingID',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'BookingID', 'BookingID');
    }
}
