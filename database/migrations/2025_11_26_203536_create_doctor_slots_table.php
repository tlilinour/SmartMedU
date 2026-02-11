<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('doctor_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->datetime('start_time');
            $table->datetime('end_time');
            $table->integer('duration')->default(30); // en minutes
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            
            $table->index(['doctor_id', 'start_time']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctor_slots');
    }
};