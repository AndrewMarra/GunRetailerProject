<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Orders bundle migration (loaded via OrdersServiceProvider). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_number')->unique();
            $table->string('status')->default('pending'); // pending, processing, shipped, completed, cancelled
            $table->string('shipping_method'); // ffl_transfer, home_delivery, in_store_pickup

            // Cross-bundle link: an FFL transfer ships to a Compliance-managed dealer.
            $table->foreignId('ffl_dealer_id')->nullable()->constrained('ffl_dealers')->nullOnDelete();
            $table->date('pickup_date')->nullable(); // for in_store_pickup

            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax', 10, 2);
            $table->decimal('shipping', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            $table->text('notes')->nullable();
            $table->timestamp('placed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
