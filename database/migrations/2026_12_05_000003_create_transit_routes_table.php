<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transit_routes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 150);
            $table->foreignId('origin_terminal_id')->constrained('terminals')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('destination_terminal_id')->constrained('terminals')->cascadeOnUpdate()->restrictOnDelete();
            $table->json('stops')->nullable();
            $table->decimal('distance_km', 5, 1)->default(0);
            $table->unsignedSmallInteger('estimated_minutes')->default(30);
            $table->unsignedInteger('fare')->default(5000);
            $table->enum('vehicle_category', ['Angkot', 'Bentor Listrik', 'Mikrobus', 'Shuttle'])->default('Angkot');
            $table->string('corridor_color', 20)->default('#0F766E');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transit_routes');
    }
};
