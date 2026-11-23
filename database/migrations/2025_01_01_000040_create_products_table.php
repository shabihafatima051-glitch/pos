<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('sku', 30)->unique();
            $table->string('barcode', 20)->nullable()->unique();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->decimal('purchase_price', 10, 2);
            $table->decimal('sale_price', 10, 2);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('reorder_level')->default(0);
            $table->string('unit', 10)->default('piece');
            $table->string('image')->nullable();
            $table->string('description', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['name', 'category_id']);
        });

        // DB-level safety net: stock can never go negative, whatever the code path.
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('
                CREATE TRIGGER products_stock_nonnegative_insert
                BEFORE INSERT ON products WHEN NEW.stock_quantity < 0
                BEGIN SELECT RAISE(ABORT, "stock_quantity cannot be negative"); END
            ');
            DB::statement('
                CREATE TRIGGER products_stock_nonnegative_update
                BEFORE UPDATE ON products WHEN NEW.stock_quantity < 0
                BEGIN SELECT RAISE(ABORT, "stock_quantity cannot be negative"); END
            ');
        } elseif (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE products ADD CONSTRAINT chk_products_stock_nonneg CHECK (stock_quantity >= 0)');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('DROP TRIGGER IF EXISTS products_stock_nonnegative_insert');
            DB::statement('DROP TRIGGER IF EXISTS products_stock_nonnegative_update');
        }

        Schema::dropIfExists('products');
    }
};
