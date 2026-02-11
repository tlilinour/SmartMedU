<?php
// app/Models/MedicalConsultation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalConsultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'student_id', 
        'consultation_date',
        'consultation_time',
        'symptoms',
        'diagnosis',
        'treatment', 
        'prescription',
        'notes',
        'status'
    ];

    protected $casts = [
        'consultation_date' => 'date',
    ];

    // Relation avec le docteur
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Relation avec l'étudiant
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}