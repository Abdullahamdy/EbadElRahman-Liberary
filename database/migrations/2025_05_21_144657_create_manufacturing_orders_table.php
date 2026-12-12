<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('manufacturing_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number'); // رقم أمر التصنيع
            $table->date('order_date'); // التاريخ
            $table->string('product_code'); // كود المنتج
            $table->string('product_name'); // اسم المنتج
            $table->integer('required_quantity_cartons'); // الكمية المطلوبة (كرتونة)
            $table->integer('required_quantity_kg'); // الكمية المطلوبة (كجم)
            $table->integer('available_quantity_kg')->nullable(); // كمية المنصرف
            $table->decimal('unit_weight_kg', 8, 2)->nullable(); // وزن القطعة
            $table->string('packaging')->nullable(); // التعبئة
            $table->string('carton_type')->nullable(); // الكرتونة
            $table->string('wrapping')->nullable(); // الربطة
            $table->string('label')->nullable(); // الطبلية
            $table->string('space')->nullable(); // المسافة
            $table->string('width')->nullable(); // العرض
            $table->string('flap_size')->nullable(); // حجم الفلاف
            $table->string('general_size')->nullable(); // الحجم العام
            $table->integer('total_quantity')->nullable(); // الكمية الكلية
            $table->string('color')->nullable(); // اللون
            $table->string('printer')->nullable(); // المطبعة
            $table->string('clash_number')->nullable(); // عدد الاكلايش
            $table->string('attachments')->nullable(); // المرفقات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_orders');
    }
};
