<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('bean_type')->nullable()->after('roast_level');
            $table->string('region')->nullable()->after('altitude');
            $table->string('process')->nullable()->after('region');
            $table->string('varietal')->nullable()->after('process');
            $table->text('description')->nullable()->after('sensory_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['bean_type', 'region', 'process', 'varietal', 'description']);
        });
    }
};
