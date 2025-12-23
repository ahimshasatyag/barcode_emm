<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->increments('id');
            $table->string('category_name', 100)->nullable();
            $table->string('category_code', 100)->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('m_product_kategori')) {
            DB::statement("
                INSERT INTO product_categories (id, category_name, category_code, created_at, updated_at)
                SELECT id_product_kategori, nm_product_kategori, kode_product_kategori, date_create, date_update
                FROM m_product_kategori
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};
