<?php

namespace App\Http\Requests\Backend;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $productId = $this->route('product') ?? $this->id;
        if (is_object($productId)) {
            $productId = $productId->id;
        }

        return [
            'product_category_id' => ['nullable', 'integer', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'product_code' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'product_code')->ignore($productId),
            ],
            'product_type' => ['required', 'string', Rule::in(array_keys(Product::PRODUCT_TYPES))],
            'brand_or_publisher' => ['nullable', 'string', 'max:255'],
            'author_or_origin' => ['nullable', 'string', 'max:255'],
            'stage_or_grade' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:100'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'featured' => ['nullable', 'boolean'],
            'status' => ['required', 'boolean'],

            // Optional legacy fields
            'source' => ['nullable', 'string', 'max:255'],
            'standard_size' => ['nullable', 'string', 'max:255'],
            'sample_count' => ['nullable', 'string', 'max:255'],
            'net_weight' => ['nullable', 'numeric', 'min:0'],
            'pure_weight' => ['nullable', 'numeric', 'min:0'],
            'total_weight' => ['nullable', 'numeric', 'min:0'],
            'carton_name' => ['nullable', 'string', 'max:255'],
            'carton_size' => ['nullable', 'string', 'max:255'],
            'carton_weight' => ['nullable', 'numeric', 'min:0'],
            'carton_barcode' => ['nullable', 'string', 'max:255'],
            'product_material' => ['nullable', 'string', 'max:255'],
            'product_label_ar' => ['nullable', 'string', 'max:255'],
            'product_label_en' => ['nullable', 'string', 'max:255'],
            'wrapper_material' => ['nullable', 'string', 'max:255'],
            'wrapper_barcode' => ['nullable', 'string', 'max:255'],
            'wrapper_size' => ['nullable', 'string', 'max:255'],
            'wrapper_weight' => ['nullable', 'numeric', 'min:0'],
            'samples_per_bundle' => ['nullable', 'string', 'max:255'],
            'bundles_per_carton' => ['nullable', 'string', 'max:255'],
            'carton_layers' => ['nullable', 'string', 'max:255'],
            'product_thickness' => ['nullable', 'string', 'max:255'],
            'sheet_width' => ['nullable', 'string', 'max:255'],
            'cartons_per_palette' => ['nullable', 'string', 'max:255'],
            'stock_percentage' => ['nullable', 'numeric', 'between:0,100'],
        ];
    }
}
