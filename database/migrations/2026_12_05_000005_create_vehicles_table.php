<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('unit_code', 20)->unique();
            $table->string('plate_number', 25)->unique();
            $table->enum('category', ['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'])->default('Angkot');
            $table->string('brand_model', 100);
            $table->unsignedSmallInteger('seat_capacity')->default(12);
            $table->unsignedSmallInteger('manufacture_year')->default(2023);
            $table->foreignId('driver_id')->nullable()->constrained('drivers')->cascadeOnUpdate()->nullOnDelete();
            $table->enum('status', ['operating', 'maintenance', 'inactive'])->default('operating');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
