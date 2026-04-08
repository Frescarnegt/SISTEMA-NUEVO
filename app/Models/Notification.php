<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Notification extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'notifications';

    public $fillable = [
        'user_id',
        'name',
        'description',
        'read'
    ];

    protected $casts = [
        'name' => 'string',
        'description' => 'string',
        'read' => 'string'
    ];

    public static array $rules = [
        'user_id' => 'required',
        'name' => 'required|string|max:125',
        'description' => 'required|string|max:250',
        'read' => 'nullable|string|max:1',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
