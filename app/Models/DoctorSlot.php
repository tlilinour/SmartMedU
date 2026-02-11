<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'start_time', 
        'end_time',
        'duration',
        'is_available'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_available' => 'boolean'
    ];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function appointment()
    {
        return $this->hasOne(Appointment::class, 'slot_id');
    }

    // Scope pour les créneaux disponibles
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
                    ->where('start_time', '>', now());
    }

    // Scope pour les créneaux d'un médecin spécifique
    public function scopeForDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }
}