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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('medicine_name', 255);
            $table->string('generic_name', 255);
            $table->string('category', 255);
            $table->integer('quantity');
            $table->date('expiration_date');
            $table->decimal('price', 10, 2);
            $table->enum('status', ['Available', 'Unavailable']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};
