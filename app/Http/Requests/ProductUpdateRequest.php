<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ProductUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required_without_all:category_id,price,stock|sometimes|string|max:255',
           'category_id' => 'sometimes|exists:categories,id',
           'price' => 'sometimes|numeric|gt:0',
           'stock' => 'sometimes|integer|min:0'
        ];
    }

    public function after(): array
    {
        return [
            function(Validator $validator){
                if(!$this->hasAny(['name','category_id','price','stock'])){
                    $validator->errors()->add(
                        'product',
                        'at least one product field must be provided'
                    );
                }
            }
        ];
    }
}
