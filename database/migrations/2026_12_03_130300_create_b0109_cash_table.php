<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0109_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->date('due_on')->nullable();
            $table->string('method_name');
            $table->string('money_state');
            $table->boolean('receipt_sent')->default(false);
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0109_cash');
    }
};
