<?php

namespace App\Http\Requests;

use App\Models\Shop;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:255|string',
            'category' => 'required|string|max:255',
            'description' => [
                'required',
                'string',
                'max:255',
                // Custom rule for uniqueness within the shop
                function ($attribute, $value, $fail) {
                    $exists = \App\Models\Product::where('name', $this->name)
                        ->where('description', $value)
                        ->where('shop_id', $this->shop_id)
                        ->exists();

                    if ($exists) {
                        $fail("A product with this name and description already exists in this shop.");
                    }
                },
            ],
            'price' => 'required|integer',
            'shop_id' => 'required|integer|exists:shops,id',
            'quantity' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ];
    }

}
