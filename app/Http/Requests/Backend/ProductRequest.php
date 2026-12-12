<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'product_code' => 'nullable|string|unique:products,product_code,' . $this->id,
            'product_name' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'standard_size' => 'nullable|string|max:255',
            'sample_count' => 'nullable|string|max:255',
            'net_weight' => 'nullable|numeric|min:0',
            'pure_weight' => 'nullable|numeric|min:0',
            'total_weight' => 'nullable|numeric|min:0',
            'carton_name' => 'nullable|string|max:255',

            'carton_size' => 'nullable|string|max:255',
            'carton_weight' => 'nullable|numeric|min:0',
            'carton_barcode' => 'nullable|string|max:255',
            'product_material' => 'nullable|string|max:255',
            'product_label_ar' => 'nullable|string|max:255',
            'product_label_en' => 'nullable|string|max:255',
            'wrapper_material' => 'nullable|string|max:255',
            'wrapper_barcode' => 'nullable|string|max:255',
            'wrapper_size' => 'nullable|string|max:255',
            'wrapper_weight' => 'nullable|numeric|min:0',
            'samples_per_bundle' => 'nullable|string|max:255',
            'bundles_per_carton' => 'nullable|string|max:255',
            'carton_layers' => 'nullable|string|max:255',
            'product_thickness' => 'nullable|string|max:255',
            'sheet_width' => 'nullable|string|max:255',
            'cartons_per_palette' => 'nullable|string|max:255',
            'stock_percentage' => 'nullable|numeric|between:0,100',
        ];
    }
}
