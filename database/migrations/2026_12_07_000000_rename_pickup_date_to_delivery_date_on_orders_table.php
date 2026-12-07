<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex(['pickup_date', 'time_slot', 'status']);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->renameColumn('pickup_date', 'delivery_date');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->index(['delivery_date', 'time_slot', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex(['delivery_date', 'time_slot', 'status']);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->renameColumn('delivery_date', 'pickup_date');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->index(['pickup_date', 'time_slot', 'status']);
        });
    }
};
