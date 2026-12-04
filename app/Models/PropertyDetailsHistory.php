<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyDetailsHistory extends Model
{
    protected $table = 'proparty_details_history';

    protected $fillable = [
        'user_id',
        'proparty_id',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class, 'proparty_id');
    }
}
