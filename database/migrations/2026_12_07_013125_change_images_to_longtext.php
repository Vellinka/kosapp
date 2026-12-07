<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('kosts') && Schema::hasColumn('kosts', 'image')) {
            DB::statement('ALTER TABLE kosts MODIFY image LONGTEXT NULL');
        }

        if (Schema::hasTable('rooms') && Schema::hasColumn('rooms', 'image')) {
            DB::statement('ALTER TABLE rooms MODIFY image LONGTEXT NULL');
        }

        if (Schema::hasTable('payments')) {
            foreach (['proof', 'proof_image', 'payment_proof', 'image'] as $col) {
                if (Schema::hasColumn('payments', $col)) {
                    DB::statement("ALTER TABLE payments MODIFY {$col} LONGTEXT NULL");
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};