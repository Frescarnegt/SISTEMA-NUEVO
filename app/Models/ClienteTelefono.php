<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClienteTelefono extends Model implements HasMedia
{
    use InteractsWithMedia;
    use HasFactory;
    use SoftDeletes;


    public $table = 'cliente_telefonos';

    public $fillable = [
        'cliente_id',
        'numero',
        'principal',
        'whatsapp',
    ];

    protected $casts = [
        'numero' => 'string',
        'principal' => 'string',
        'whatsapp' => 'string',
    ];

    public static array $rules = [
        'cliente_id' => 'required',
        'numero' => 'required|string|max:12',
        'principal' => 'nullable|string|max:2',
        'whatsapp' => 'nullable|string|max:2',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function cliente(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Cliente::class, 'cliente_id');
    }
}
