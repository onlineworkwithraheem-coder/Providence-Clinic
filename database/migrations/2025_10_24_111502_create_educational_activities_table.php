<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('educational_activities', function (Blueprint $table) { // Already correct
            $table->id();
            $table->string('title');
            $table->string('type'); // seminar, practical, lecture, workshop
            $table->text('description');
            $table->dateTime('date_time');
            $table->string('duration');
            $table->string('instructor');
            $table->string('location');
            $table->integer('max_participants');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('educational_activities');
    }
};