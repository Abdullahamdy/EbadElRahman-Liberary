<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrder;
use Carbon\Carbon;

class ManufacturingOrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'order_number' => 'MO-1001',
                'order_date' => Carbon::now()->subDays(5),
                'product_name' => 'منتج الشوكولاتة',
                'product_code' => 'CHOC-001',
                'required_quantity_cartons' => 20,
                'required_quantity_kg' => 100,
                'unit_weight_kg' => 5.0,
            ],
            [
                'order_number' => 'MO-1002',
                'order_date' => Carbon::now()->subDays(4),
                'product_name' => 'بسكويت الفانيليا',
                'product_code' => 'VANI-002',
                'required_quantity_cartons' => 15,
                'required_quantity_kg' => 75,
                'unit_weight_kg' => 5.0,
            ],
            [
                'order_number' => 'MO-1003',
                'order_date' => Carbon::now()->subDays(3),
                'product_name' => 'عصير برتقال',
                'product_code' => 'ORJU-003',
                'required_quantity_cartons' => 30,
                'required_quantity_kg' => 150,
                'unit_weight_kg' => 5.0,
            ],
            [
                'order_number' => 'MO-1004',
                'order_date' => Carbon::now()->subDays(2),
                'product_name' => 'ماء معدني',
                'product_code' => 'WATR-004',
                'required_quantity_cartons' => 50,
                'required_quantity_kg' => 250,
                'unit_weight_kg' => 5.0,
            ],
            [
                'order_number' => 'MO-1005',
                'order_date' => Carbon::now()->subDay(),
                'product_name' => 'قهوة سريعة التحضير',
                'product_code' => 'COFF-005',
                'required_quantity_cartons' => 10,
                'required_quantity_kg' => 50,
                'unit_weight_kg' => 5.0,
            ],
        ];

        foreach ($orders as $order) {
            ManufacturingOrder::create($order);
        }
    }
}
