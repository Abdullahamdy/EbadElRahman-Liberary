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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->nullable()->unique();
            $table->string('product_name')->nullable();
            $table->string('source')->nullable();
            $table->string('standard_size')->nullable();
            $table->string('sample_count')->nullable();
            $table->string('net_weight', 10, 2)->nullable(); // وزن المنتج بالجرام
            $table->string('pure_weight', 10, 2)->nullable(); // الوزن الصافي بالكيلوجرام
            $table->string('total_weight', 10, 2)->nullable(); // الوزن الإجمالي بالكيلوجرام
            $table->string('carton_name')->nullable();

            // حقول إضافية
            $table->string('carton_size')->nullable();
            $table->string('carton_weight', 10, 2)->nullable();
            $table->string('carton_barcode')->nullable();
            $table->string('product_material')->nullable();
            $table->string('product_label_ar')->nullable();
            $table->string('product_label_en')->nullable();
            $table->string('wrapper_material')->nullable();
            $table->string('wrapper_barcode')->nullable();
            $table->string('wrapper_size')->nullable();
            $table->string('wrapper_weight', 10, 2)->nullable();
            $table->string('samples_per_bundle')->nullable();
            $table->string('bundles_per_carton')->nullable();
            $table->string('carton_layers')->nullable();
            $table->string('product_thickness')->nullable();
            $table->string('sheet_width')->nullable();
            $table->string('cartons_per_palette')->nullable();
            $table->string('stock_percentage', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
