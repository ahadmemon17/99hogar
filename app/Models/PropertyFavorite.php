<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyFavorite extends Model
{
    protected $table = 'property_favorites';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'property_id',
        'created_at',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}