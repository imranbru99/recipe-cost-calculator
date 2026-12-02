<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0086_record', function (Blueprint $table) {
            $table->id();
            $table->string('recipe_name');
            $table->unsignedInteger('portion_count')->default(0);
            $table->decimal('food_cost', 12, 2)->default(0);
            $table->date('tested_on')->nullable();
            $table->string('ticket_no');
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0086_record');
    }
};
