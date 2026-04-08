<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class TransactionType extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'transaction_types';

    public $fillable = [
        'name',
        'direction',
        'visibility'
    ];

    protected $casts = [
        'name' => 'string',
        'direction' => 'string',
        'visibility' => 'string'
    ];

    public static array $rules = [
        'name' => 'required|string|max:45',
        'direction' => 'required|string|max:200',
        'visibility' => 'required|string|max:200',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function transactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Transaction::class, 'transaction_type_id');
    }
}
