<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SedeUser extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'sede_users';

    public $fillable = [
        'sede_id',
        'user_id',
        'fecha_inicio',
        'fecha_fin'
    ];

    protected $casts = [
        'sede_id' => 'integer',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date'
    ];

    public static array $rules = [
        'sede_id' => 'required|integer',
        'user_id' => 'required',
        'fecha_inicio' => 'required',
        'fecha_fin' => 'nullable',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function sede(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Sede::class, 'sede_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
