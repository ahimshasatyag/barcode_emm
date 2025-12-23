<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_locations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';
            $table->increments('id');
            $table->string('location_name', 256)->nullable();
            $table->unsignedInteger('parent_id')->nullable();
            $table->string('full_name', 256)->nullable();
            $table->unsignedInteger('warehouse_id')->nullable();
        });
        if (Schema::hasTable('m_product_lokasi')) {
            DB::statement("
                INSERT INTO product_locations (id, location_name, parent_id, full_name, warehouse_id)
                SELECT id_product_lokasi, nm_product_lokasi, id_product_lokasi_parent, complete_name, id_gudang
                FROM m_product_lokasi
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_locations');
    }
};
