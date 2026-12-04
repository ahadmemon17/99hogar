<?php

namespace App\Models;

use App\Helpers\Pagination;
use App\Helpers\General;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Class Page
 *
 * Model for the `page` table.
 * Handles listing pages for admin with search and pagination.
 *
 * @package App\Models
 */
class Cities extends Model
{
    /**
     * The name of the table associated with the model.
     *
     * @var string
     */
    protected $table = 'cities';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['city', 'state_id'];

    /**
     * Retrieves paginated list of pages for admin with search capability.
     *
     * @param array $postData The data passed for pagination and search.
     * @return array The paginated and formatted list of pages.
     */
    public function users()
    {

        return $this->hasMany(MainUsers::class, 'city_id'); // Adjust if foreign key is different
    }
    public function state()
    {
        return $this->belongsTo(States::class, 'state_id'); // Ensure 'state_id' exists in cities table
    }
    public function areas()
    {
        return $this->hasMany(Area::class, 'city_id');
    }
}
