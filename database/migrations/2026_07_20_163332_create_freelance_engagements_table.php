<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('freelance_engagements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('placement')->nullable();
            $table->string('engagement_type')->default('freelance');
            $table->date('contract_start')->nullable();
            $table->date('contract_end')->nullable();
            $table->boolean('esign_sent')->default(false);
            $table->decimal('stamp_duty_cost', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['engagement_type', 'contract_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('freelance_engagements');
    }
};
