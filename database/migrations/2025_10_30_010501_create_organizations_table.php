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
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->foreignId('parent_organization_id')->nullable()->constrained('organizations')->onDelete('cascade');
            $table->string('organization_type')->default('company'); // company, subsidiary, division, etc.
            $table->json('contact_details')->nullable(); // phone, email, address
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['parent_organization_id', 'is_active']);
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
