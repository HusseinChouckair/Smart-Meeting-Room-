<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnouncementsReaction extends Model
{
    use HasFactory;

    protected $table = 'announcements_reactions';
    public $timestamps = false;

    protected $fillable = ['announcement_id', 'user_id', 'reaction_type'];

    public function announcement()
    {
        return $this->belongsTo(Announcement::class, 'announcement_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}