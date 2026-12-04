<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyViewEvent extends Model
{
    protected $table = 'property_view_events';

    public $timestamps = false;

    protected $fillable = [
        'property_id',
        'owner_id',
        'viewer_id',
        'created_at',
    ];
}