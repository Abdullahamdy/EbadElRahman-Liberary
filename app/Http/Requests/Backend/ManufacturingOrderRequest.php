<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class ManufacturingOrderRequest extends FormRequest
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
   public function rules()
{
    return [
        'order_number' => 'required|string', // رقم أمر التصنيع
        'order_date' => 'required|date', // التاريخ
        'product_code' => 'required|string', // كود المنتج
        'product_name' => 'required|string', // اسم المنتج
        'required_quantity_cartons' => 'required|integer|min:1', // الكمية المطلوبة (كرتونة)
        'required_quantity_kg' => 'required|integer|min:1', // الكمية المطلوبة (كجم)
        'available_quantity_kg' => 'nullable|integer|min:0', // كمية المنصرف
        'unit_weight_kg' => 'nullable|numeric|min:0', // وزن القطعة
        'packaging' => 'nullable|string', // التعبئة
        'carton_type' => 'nullable|string', // الكرتونة
        'wrapping' => 'nullable|string', // الربطة
        'label' => 'nullable|string', // الطبلية
        'space' => 'nullable|string', // المسافة
        'width' => 'nullable|string', // العرض
        'flap_size' => 'nullable|string', // حجم الفلاف
        'general_size' => 'nullable|string', // الحجم العام
        'total_quantity' => 'nullable|integer|min:0', // الكمية الكلية
        'color' => 'nullable|string', // اللون
        'printer' => 'nullable|string', // المطبعة
        'clash_number' => 'nullable|string', // عدد الاكلايش
        'attachments' => 'nullable|string', // المرفقات
    ];
}
}
