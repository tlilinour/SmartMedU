<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('medical_consultations', function (Blueprint $table) {
            // Vérifie si la colonne n'existe pas déjà avant de l'ajouter
            if (!Schema::hasColumn('medical_consultations', 'reason')) {
                $table->text('reason')->after('consultation_time');
            }
            
            if (!Schema::hasColumn('medical_consultations', 'diagnosis')) {
                $table->text('diagnosis')->nullable()->after('reason');
            }
            
            if (!Schema::hasColumn('medical_consultations', 'treatment')) {
                $table->text('treatment')->nullable()->after('diagnosis');
            }
            
            if (!Schema::hasColumn('medical_consultations', 'prescription')) {
                $table->text('prescription')->nullable()->after('treatment');
            }
            
            if (!Schema::hasColumn('medical_consultations', 'notes')) {
                $table->text('notes')->nullable()->after('prescription');
            }
            
            if (!Schema::hasColumn('medical_consultations', 'status')) {
                $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled')->after('notes');
            }
        });
    }

    public function down()
    {
        Schema::table('medical_consultations', function (Blueprint $table) {
            $table->dropColumn(['reason', 'diagnosis', 'treatment', 'prescription', 'notes', 'status']);
        });
    }
};