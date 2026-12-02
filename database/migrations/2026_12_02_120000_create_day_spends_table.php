<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('day_spends', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('item');
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('need')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day_spends');
    }
};
