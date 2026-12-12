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
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('product_category_id')
                ->nullable()
                ->after('id')
                ->constrained('product_categories')
                ->nullOnDelete();
            $table->string('name')->nullable()->after('product_category_id');
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('product_type')->default('general')->after('slug'); // book, stationery, bukhoor, gift, general
            $table->string('brand_or_publisher')->nullable()->after('product_type');
            $table->string('author_or_origin')->nullable()->after('brand_or_publisher');
            $table->string('stage_or_grade')->nullable()->after('author_or_origin');
            $table->string('subject')->nullable()->after('stage_or_grade');
            $table->text('description')->nullable()->after('subject');
            $table->decimal('price', 10, 2)->default(0)->after('description');
            $table->decimal('discount_price', 10, 2)->nullable()->after('price');
            $table->unsignedInteger('quantity')->default(0)->after('discount_price');
            $table->decimal('weight', 8, 2)->nullable()->after('quantity');
            $table->string('unit')->nullable()->after('weight');
            $table->string('cover')->nullable()->after('unit');
            $table->boolean('featured')->default(false)->after('cover');
            $table->boolean('status')->default(true)->after('featured');
            $table->json('attributes_json')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['product_category_id']);
            $table->dropColumn([
                'product_category_id',
                'name',
                'slug',
                'product_type',
                'brand_or_publisher',
                'author_or_origin',
                'stage_or_grade',
                'subject',
                'description',
                'price',
                'discount_price',
                'quantity',
                'weight',
                'unit',
                'cover',
                'featured',
                'status',
                'attributes_json',
            ]);
        });
    }
};
