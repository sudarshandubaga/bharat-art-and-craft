<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'length_cm')) {
                $table->decimal('length_cm', 10, 2)->nullable()->after('cbm');
            }
            if (!Schema::hasColumn('products', 'breadth_cm')) {
                $table->decimal('breadth_cm', 10, 2)->nullable()->after('length_cm');
            }
            if (!Schema::hasColumn('products', 'height_cm')) {
                $table->decimal('height_cm', 10, 2)->nullable()->after('breadth_cm');
            }
            if (!Schema::hasColumn('products', 'length_in')) {
                $table->decimal('length_in', 10, 2)->nullable()->after('height_cm');
            }
            if (!Schema::hasColumn('products', 'breadth_in')) {
                $table->decimal('breadth_in', 10, 2)->nullable()->after('length_in');
            }
            if (!Schema::hasColumn('products', 'height_in')) {
                $table->decimal('height_in', 10, 2)->nullable()->after('breadth_in');
            }
            if (!Schema::hasColumn('products', 'dimension')) {
                $table->string('dimension')->nullable()->after('height_in');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $cols = ['length_cm', 'breadth_cm', 'height_cm', 'length_in', 'breadth_in', 'height_in'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

