<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Table des messages
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_user_id')->constrained('users');
            $table->foreignId('to_user_id')->constrained('users');
            $table->string('subject');
            $table->text('content');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // Table de l'historique des visites
        Schema::create('medical_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users');
            $table->foreignId('doctor_id')->constrained('users');
            $table->date('visit_date');
            $table->text('reason');
            $table->text('diagnosis')->nullable();
            $table->text('prescription')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Table des conversations avec le chatbot
        Schema::create('chatbot_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->text('user_message');
            $table->text('bot_response');
            $table->string('category')->default('general');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chatbot_conversations');
        Schema::dropIfExists('medical_visits');
        Schema::dropIfExists('messages');
    }
};