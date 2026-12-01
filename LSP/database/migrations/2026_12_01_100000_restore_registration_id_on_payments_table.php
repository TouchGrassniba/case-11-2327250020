<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Restore the payment relationship when the database was migrated
     * from an older payments table definition.
     */
    public function up(): void
    {
        if (Schema::hasColumn('payments', 'registration_id')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('registration_id')
                ->nullable()
                ->unique()
                ->constrained('registrations')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('payments', 'registration_id')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['registration_id']);
            $table->dropUnique(['registration_id']);
            $table->dropColumn('registration_id');
        });
    }
};
