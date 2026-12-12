<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManufacturingOrder extends Model
{
    protected $dates = [
    'order_date',
];
    use HasFactory;
       protected $fillable = [
        'order_number',
        'order_date',
        'product_code',
        'product_name',
        'required_quantity_cartons',
        'required_quantity_kg',
        'available_quantity_kg',
        'unit_weight_kg',
        'packaging',
        'carton_type',
        'wrapping',
        'label',
        'space',
        'width',
        'flap_size',
        'general_size',
        'total_quantity',
        'color',
        'printer',
        'clash_number',
        'attachments',
    ];
}
