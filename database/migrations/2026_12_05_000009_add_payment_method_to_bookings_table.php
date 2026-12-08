<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('payment_method', ['tunai', 'qris', 'transfer'])
                ->default('tunai')
                ->after('total_fare');
            $table->string('payment_reference', 60)
                ->nullable()
                ->after('payment_method');
            $table->timestamp('paid_at')
                ->nullable()
                ->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'payment_reference', 'paid_at']);
        });
    }
};
