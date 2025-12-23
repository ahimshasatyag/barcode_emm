<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_brands', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->increments('id');
            $table->string('brand_name', 100)->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('m_product_brand')) {
            DB::statement("
                INSERT INTO product_brands (id, brand_name, created_at, updated_at)
                SELECT id_product_brand, nm_product_brand, date_create, date_update
                FROM m_product_brand
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_brands');
    }
};
