<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('medical_license')->nullable()->unique();
            $table->string('specialty')->nullable();
            $table->enum('status', ['active', 'pending', 'suspended'])->default('pending');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['medical_license', 'specialty', 'status']);
        });
    }
};