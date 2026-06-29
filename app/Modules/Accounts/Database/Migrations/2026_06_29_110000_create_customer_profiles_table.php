<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Accounts bundle migration (loaded via AccountsServiceProvider). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            $table->date('date_of_birth')->nullable();
            $table->string('phone')->nullable();

            // Identity. id_number + ssn are stored encrypted (TEXT — the ciphertext is long).
            $table->string('id_type')->nullable(); // drivers_license, state_id, passport, military_id
            $table->text('id_number')->nullable();
            $table->text('ssn')->nullable();

            $table->string('address_line1')->nullable();
            $table->string('city')->nullable();
            $table->string('state', 2)->nullable();
            $table->string('postal_code', 10)->nullable();

            // Uploaded ID photos live on the private 'local' disk; only paths are stored.
            $table->string('id_front_path')->nullable();
            $table->string('id_back_path')->nullable();

            $table->boolean('certified_eligible')->default(false);
            $table->boolean('newsletter_opt_in')->default(false);
            $table->string('verification_status')->default('pending'); // pending, verified, rejected

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_profiles');
    }
};
