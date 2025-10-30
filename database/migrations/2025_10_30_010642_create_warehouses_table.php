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
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->foreignId('office_id')->constrained()->onDelete('cascade');
            $table->string('warehouse_type')->default('general'); // general, cold_storage, hazmat, etc.
            $table->json('address')->nullable();
            $table->json('contact_details')->nullable();
            $table->decimal('storage_capacity', 10, 2)->nullable(); // in cubic meters or other unit
            $table->string('capacity_unit')->default('cubic_meters');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['office_id', 'warehouse_type', 'is_active']);
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
