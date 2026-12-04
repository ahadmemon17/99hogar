<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reel extends Model
{
    protected $table = 'reels';

    protected $fillable = [
        'user_id',
        'title',
        'caption',
        'video_path',
        'poster_path',
        'agent_name',
        'price',
        'location',
        'property_url',
        'likes_count',
        'sort_order',
        'is_active',
        'approval_status',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'likes_count' => 'integer',
        'sort_order' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}