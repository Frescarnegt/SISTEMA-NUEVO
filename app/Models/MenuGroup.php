<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class MenuGroup extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'menu_groups';

    public $fillable = [
        'name',
        'order'
    ];

    protected $casts = [
        'name' => 'string',
        'order' => 'integer'
    ];

    public static array $rules = [
        'name' => 'required|string|max:100',
        'order' => 'required|integer',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function menuItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\MenuItem::class, 'menu_group_id');
    }
}
