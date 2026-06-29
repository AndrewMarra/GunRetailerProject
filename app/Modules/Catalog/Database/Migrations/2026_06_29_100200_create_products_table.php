<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();

            $table->foreignId('manufacturer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            // Kept as portable strings (not DB enums) so the same migration runs on
            // both SQLite (tests) and MySQL (dev/prod). Allowed values live on the model.
            $table->string('type')->index();           // handgun, rifle, shotgun, ammunition, accessory
            $table->string('condition')->default('new'); // new, used
            $table->string('caliber')->nullable()->index();
            $table->unsignedSmallInteger('capacity')->nullable();

            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->index();
            $table->decimal('msrp', 10, 2)->nullable();
            $table->unsignedInteger('stock_qty')->default(0);

            $table->boolean('is_active')->default(true)->index();
            $table->boolean('requires_ffl')->default(true);
            $table->boolean('is_featured')->default(false)->index();

            $table->string('image_url')->nullable();
            $table->json('attributes')->nullable(); // freeform specs (barrel length, finish, ...)

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
