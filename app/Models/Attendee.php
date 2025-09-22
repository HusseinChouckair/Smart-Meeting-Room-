<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendee extends Model
{
    use HasFactory;
    protected $table = 'attendee';
    protected $primaryKey = 'AttendeeID';
    public $timestamps = false; 
    
    protected $fillable = [
        'UserID',
        'MeetingID',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'UserID');
    }

    public function meeting()
    {
        return $this->belongsTo(Meeting::class, 'MeetingID');
    }
}
