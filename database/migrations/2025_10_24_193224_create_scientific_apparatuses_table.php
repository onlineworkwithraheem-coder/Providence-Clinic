<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop existing tables if they exist
        Schema::dropIfExists('scientific_apparatuses');
        Schema::dropIfExists('scientific_apparatus');
        
        // Create the correct table
        Schema::create('scientific_apparatuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->text('description');
            $table->text('specifications');
            $table->decimal('price', 10, 2);
            $table->integer('stock_quantity');
            $table->string('image')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('scientific_apparatuses');
    }
};