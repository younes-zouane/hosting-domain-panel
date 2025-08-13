<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->enum('service', ['Hosting', 'DomainName']);
            $table->string('type'); // Will store types like "Shared", "VPS", ".com", ".co", etc.
            $table->string('subtype')->nullable(); // For ccTLDs where user can specify country
            $table->enum('renew_type', ['annual', 'mensual', 'trimestre']);
            $table->decimal('price', 10, 2);
            $table->decimal('trimestre_price', 10, 2)->nullable(); // Calculated automatically
            $table->decimal('mensual_price', 10, 2)->nullable(); // Calculated automatically
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
