<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->increments('id');
            $table->string('product_code')->nullable();
            $table->string('product_name')->nullable();
            $table->string('nm_product')->nullable();
            $table->mediumText('product_description')->nullable();
            $table->integer('product_category_id')->nullable();
            $table->integer('product_sub_category_id')->nullable();
            $table->integer('product_unit_id')->nullable();
            $table->unsignedInteger('product_brand_id')->nullable();
            $table->string('product_reference', 15)->nullable();
            $table->string('brochure_link', 100)->nullable();
            $table->string('photo_link', 100)->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        if (Schema::hasTable('m_product')) {
            DB::statement("
                INSERT INTO products (
                    product_code,
                    product_name,
                    nm_product,
                    product_description,
                    product_category_id,
                    product_sub_category_id,
                    product_unit_id,
                    product_brand_id,
                    product_reference,
                    brochure_link,
                    photo_link,
                    is_active,
                    created_at,
                    updated_at
                )
                SELECT
                    code_product,
                    nm_product,
                    nm_product,
                    product_deskripsi,
                    id_product_kategori,
                    id_product_sub_kategori,
                    id_product_satuan,
                    id_product_brand,
                    product_refference,
                    link_brosur,
                    link_foto,
                    COALESCE(flag_active, 1),
                    date_create,
                    date_update
                FROM m_product
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
