<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stub migration orders (hanya id + timestamps) tidak berisi data,
 * jadi aman dibuat ulang dengan kolom lengkap tanpa migrate:fresh.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('order_details');
        Schema::dropIfExists('orders');

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_code')->unique();
            $table->string('phone', 20);
            $table->text('address');
            $table->date('pickup_date');                       // tanggal pengambilan
            $table->string('time_slot', 20);                   // jam pengambilan
            $table->decimal('total_price', 12, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->string('payment_method', 20)->nullable();  // dana | gopay
            $table->string('payment_reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['pickup_date', 'time_slot', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_details');
        Schema::dropIfExists('orders');
    }
};
