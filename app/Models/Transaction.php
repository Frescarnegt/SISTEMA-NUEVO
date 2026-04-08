<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Transaction extends Model implements HasMedia
{
    use InteractsWithMedia;

    use SoftDeletes;


    public $table = 'transactions';

    public $fillable = [
        'transaction_type_id',
        'customer_id',
        'user_id',
        'date',
        'description',
        'amount_in',
        'amount_out'
    ];

    protected $casts = [
        'date' => 'date',
        'description' => 'string',
        'amount_in' => 'decimal:2',
        'amount_out' => 'decimal:2'
    ];

    public static array $rules = [
        'transaction_type_id' => 'required',
        'customer_id' => 'required',
        'user_id' => 'required',
        'date' => 'required',
        'description' => 'required|string|max:400',
        'amount_in' => 'nullable|numeric',
        'amount_out' => 'nullable|numeric',
        'created_at' => 'nullable',
        'updated_at' => 'nullable',
        'deleted_at' => 'nullable'
    ];

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Customer::class, 'customer_id');
    }

    public function transactionType(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\TransactionType::class, 'transaction_type_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
