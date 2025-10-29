<?php

// database/migrations/2025_10_29_000003_create_reservations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
{
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('resource_id')->constrained('resources')->onDelete('cascade');

        $table->enum('category', ['car', 'lrm', 'conference']);

        $table->dateTime('start_time');
        $table->dateTime('end_time');

        $table->string('title')->nullable();
        $table->text('notes')->nullable();

        // Car Reservation Extra Details
        $table->string('destination')->nullable();
        $table->string('purpose')->nullable();
        $table->string('driver_assigned')->nullable();
        $table->integer('passenger_count')->nullable();

        $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');

        $table->timestamps();
    });
}


    public function down() {
        Schema::dropIfExists('reservations');
    }
};

