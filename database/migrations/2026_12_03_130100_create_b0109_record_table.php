<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0109_record', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no');
            $table->string('table_code');
            $table->unsignedInteger('cover_count')->default(0);
            $table->string('priority_band');
            $table->string('external_ref');
            $table->date('renewal_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0109_record');
    }
};
