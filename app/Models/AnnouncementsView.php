<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnouncementsView extends Model
{
    use HasFactory;

    protected $table = 'announcement_views';
    public $timestamps = false;

    protected $fillable = ['announcement_id', 'user_id', 'viewed'];

    protected $attributes = [
        'viewed' => 0
    ];

    public function announcement()
    {
        return $this->belongsTo(Announcement::class, 'announcement_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}