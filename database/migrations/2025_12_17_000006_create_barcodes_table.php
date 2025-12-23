<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barcodes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_product')->nullable();
            $table->unsignedInteger('id_product_locations')->nullable();
            $table->string('sn', 256)->nullable();
            $table->date('date')->nullable();
            $table->string('status', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barcodes');
    }
};
