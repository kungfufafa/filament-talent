<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('satellite_webhooks', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Shelf Inventory"
            $table->string('url');  // e.g., "https://shelf.test/api/webhooks/employees"
            $table->string('secret_token')->nullable(); // For satellite to verify payload origin
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('satellite_webhooks');
    }
};
