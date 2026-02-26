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
         Schema::create('pricings', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('price');
            $table->string('duration');
            $table->text('features')->nullable();
            $table->string('button_text')->nullable()->default('Get Started Now');
            $table->string('button_link')->nullable()->default('#');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricings');
    }
};
