<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Compliance bundle migration (loaded via ComplianceServiceProvider). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ffl_dealers', function (Blueprint $table) {
            $table->id();
            $table->string('license_number')->unique();
            $table->string('business_name');
            $table->string('owner_name');
            $table->string('license_type'); // "01 - Dealer", "07 - Manufacturer", ...
            $table->string('phone')->nullable();
            $table->string('city');
            $table->string('state', 2);
            $table->string('status')->default('active'); // active, pending, expired, revoked
            $table->date('expiration_date');
            $table->boolean('premises_check')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ffl_dealers');
    }
};
