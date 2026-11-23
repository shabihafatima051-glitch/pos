<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->decimal('opening_cash', 10, 2);
            $table->decimal('expected_cash', 10, 2)->nullable();
            $table->decimal('counted_cash', 10, 2)->nullable();
            $table->decimal('difference', 10, 2)->nullable();
            $table->string('closing_note')->nullable();
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            $table->string('status', 10)->default('open')->index();
            $table->timestamps();
        });

        // One open shift per cashier at the DB level.
        if (in_array(DB::getDriverName(), ['sqlite', 'pgsql'])) {
            DB::statement("CREATE UNIQUE INDEX shifts_one_open_per_user ON shifts (user_id) WHERE status = 'open'");
        } elseif (DB::getDriverName() === 'mysql') {
            // MySQL has no partial indexes: generated column is NULL for closed
            // shifts (multiple NULLs allowed) and user_id while open.
            DB::statement('ALTER TABLE shifts ADD open_user_key BIGINT UNSIGNED GENERATED ALWAYS AS (IF(status = \'open\', user_id, NULL)) STORED');
            DB::statement('CREATE UNIQUE INDEX shifts_one_open_per_user ON shifts (open_user_key)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
