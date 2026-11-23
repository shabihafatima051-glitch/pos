<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name', 100);
            $table->string('store_address')->nullable();
            $table->string('store_phone', 15)->nullable();
            $table->string('store_logo')->nullable();
            $table->string('currency_symbol', 5)->default('Rs');
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->string('receipt_footer', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
