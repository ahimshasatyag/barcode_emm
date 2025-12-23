<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_sub_categories', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->increments('id');
            $table->unsignedInteger('product_category_id')->nullable();
            $table->string('sub_category_name', 100)->nullable();
            $table->string('category_type', 5)->nullable();
            $table->string('sub_category_code', 100)->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('m_product_sub_kategori')) {
            DB::statement("
                INSERT INTO product_sub_categories (
                    id,
                    product_category_id,
                    sub_category_name,
                    category_type,
                    sub_category_code,
                    created_at,
                    updated_at
                )
                SELECT
                    id_product_sub_kategori,
                    id_product_kategori,
                    nm_product_sub_kategori,
                    type_kategori,
                    kode_product_sub_kategori,
                    date_create,
                    date_update
                FROM m_product_sub_kategori
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_sub_categories');
    }
};
