<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CategoryMenu;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'image_url',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(CategoryMenu::class, 'category_id', 'id');
    }
}
