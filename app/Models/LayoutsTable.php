<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayoutsTable extends Model
{
    protected $fillable = [
        'name',
        'total_floor',
        'total_table',
        'grid_x',
        'grid_y',
        'grid_index',
        'additional_layouts',
    ];

    protected $casts = [
        'grid_index' => 'object',
        'additional_layouts' => 'object',
    ];
}
