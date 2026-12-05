<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('license_number', 40)->unique();
            $table->string('name', 120);
            $table->string('phone', 25);
            $table->string('address', 255);
            $table->enum('status', ['aktif', 'cuti', 'nonaktif'])->default('aktif');
            $table->date('joined_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
