<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('payments', 'amount')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->decimal('amount', 12, 2)->nullable();
            });
        }

        if (!Schema::hasColumn('payments', 'sender_name')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('sender_name', 100)->nullable();
            });
        }

        if (!Schema::hasColumn('payments', 'payment_method')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('payment_method', 50)->nullable();
            });
        }

        if (!Schema::hasColumn('payments', 'payment_date')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dateTime('payment_date')->nullable();
            });
        }

        if (!Schema::hasColumn('payments', 'payment_proof')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('payment_proof')->nullable();
            });
        }

        if (!Schema::hasColumn('payments', 'status')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->enum('status', [
                    'pending',
                    'approved',
                    'rejected',
                ])->default('pending');
            });
        }

        if (!Schema::hasColumn('payments', 'rejection_reason')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable();
            });
        }
    }

    public function down(): void
    {
        $columns = [];

        if (Schema::hasColumn('payments', 'rejection_reason')) {
            $columns[] = 'rejection_reason';
        }

        if (Schema::hasColumn('payments', 'status')) {
            $columns[] = 'status';
        }

        if ($columns !== []) {
            Schema::table('payments', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
