<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $table = 'announcements';
    public $timestamps = false;

    protected $fillable = ['title', 'content', 'target_audience', 'created_by', 'created_at'];

    public function reactions()
    {
        return $this->hasMany(AnnouncementsReaction::class, 'announcement_id', 'id');
    }

    public function views()
    {
        return $this->hasMany(AnnouncementsView::class, 'announcement_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}