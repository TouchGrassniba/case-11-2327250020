<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('seminar_id')
                ->constrained('seminars')
                ->restrictOnDelete();

            $table->string('registration_code', 30)->unique();
            $table->decimal('amount_due', 12, 2);

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'seminar_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
