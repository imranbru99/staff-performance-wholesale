<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0801_supply', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->date('next_delivery')->nullable();
            $table->string('contact_name');
            $table->date('contract_until')->nullable();
            $table->string('warehouse_name');
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0801_supply');
    }
};
