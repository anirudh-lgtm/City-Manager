<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'tbl_cities';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'city_name',
        'state',
        'population',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];
}
