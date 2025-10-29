<?php

// database/migrations/2025_10_29_000001_create_resources_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "Boardroom A" or "Toyota Fortuner"
            $table->enum('category', ['car','lrm','conference']); // category/section
            $table->string('type')->nullable(); // optional subtype (vehicle model, room type)
            $table->integer('capacity')->nullable();
            $table->json('meta')->nullable(); // store plate_number,driver_info,features, etc.
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('category');
        });
    }

    public function down() {
        Schema::dropIfExists('resources');
    }
};
