<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0109_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->date('next_delivery')->nullable();
            $table->string('contact_name');
            $table->unsignedInteger('min_order')->default(0);
            $table->boolean('quality_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0109_supply');
    }
};
