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
        Schema::create('organization_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('business_name', 150)->default('ServiceFlow');
            $table->string('business_email', 150)->nullable();
            $table->string('business_phone', 50)->nullable();
            $table->text('business_address')->nullable();
            $table->string('website', 200)->nullable();
            $table->string('request_prefix', 10)->default('SF');
            $table->unsignedSmallInteger('default_due_days')->default(5);
            $table->boolean('allow_customer_registration')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_settings');
    }
};
