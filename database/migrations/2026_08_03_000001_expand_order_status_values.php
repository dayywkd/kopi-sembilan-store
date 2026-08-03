<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE orders MODIFY status ENUM('Awaiting Payment', 'Awaiting Verification', 'Paid', 'Packing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Awaiting Payment'"
            );
        }
    }

    public function down(): void
    {
        // Older enum values cannot be restored without losing valid order states.
    }
};
