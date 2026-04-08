<?php

namespace App\Http\Requests;

use App\Models\AdicionalProducto;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdicionalProductoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = AdicionalProducto::$rules;
        
        return $rules;
    }
}
