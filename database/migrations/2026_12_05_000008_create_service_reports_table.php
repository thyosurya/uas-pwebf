<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->string('reporter_name', 120);
            $table->string('reporter_phone', 25);
            $table->foreignId('transit_route_id')->nullable()->constrained('transit_routes')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained('vehicles')->cascadeOnUpdate()->nullOnDelete();
            $table->enum('category', [
                'ketepatan_waktu',
                'kondisi_armada',
                'fasilitas_halte',
                'pelayanan_pengemudi',
                'lainnya',
            ])->default('ketepatan_waktu');
            $table->text('message');
            $table->enum('status', ['baru', 'diproses', 'selesai'])->default('baru');
            $table->text('operator_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_reports');
    }
};
