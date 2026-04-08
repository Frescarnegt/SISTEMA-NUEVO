<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class MenuItem extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'menu_items';

    public $fillable = [
        'menu_group_id',
        'menu_item_id',
        'name',
        'order',
        'description',
        'route',
        'permission',
        'icon',
        'url'
    ];

    protected $casts = [
        'name' => 'string',
        'order' => 'integer',
        'description' => 'string',
        'route' => 'string',
        'permission' => 'string',
        'icon' => 'string',
        'url' => 'string'
    ];

    public static array $rules = [
        'menu_group_id' => 'nullable|integer',
        'menu_item_id' => 'nullable|integer',
        'name' => 'required|string|max:100',
        'order' => 'required|integer',
        'description' => 'nullable|string|max:100',
        'route' => 'nullable|string|max:100',
        'permission' => 'nullable|string|max:100',
        'icon' => 'nullable|string|max:100',
        'url' => 'nullable|string|max:200',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function menuGroup(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\MenuGroup::class, 'menu_group_id');
    }

    public function menuChilds(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\MenuItem::class, 'menu_item_id');
    }

    public function menuParent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\MenuItem::class, 'menu_item_id');
    }
}
