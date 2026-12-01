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
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('description');
            $table->string('speaker', 150);
            $table->dateTime('event_date');
            $table->dateTime('registration_deadline');
            $table->string('location');
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('quota');
            $table->string('poster')->nullable();
            $table->string('video_url', 500)->nullable();

            $table->enum('status', [
                'open',
                'closed'
            ])->default('open');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};
