<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0109_diary', function (Blueprint $table) {
            $table->id();
            $table->string('entry_title');
            $table->string('location_name');
            $table->string('severity');
            $table->string('attachment_ref');
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->string('next_step');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0109_diary');
    }
};
