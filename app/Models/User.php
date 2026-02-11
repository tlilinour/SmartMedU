<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'medical_license',
        'specialty',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // === RELATIONS EXISTANTES ===
    public function sentEmails()
    {
        return $this->hasMany(Email::class, 'from_user_id');
    }

    public function receivedEmails()
    {
        return $this->hasMany(Email::class, 'to_user_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'from_user_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'to_user_id');
    }

    // Relations pour les étudiants
    public function studentConsultations()
    {
        return $this->hasMany(MedicalConsultation::class, 'student_id');
    }

    // Relations pour les médecins
    public function doctorConsultations()
    {
        return $this->hasMany(MedicalConsultation::class, 'doctor_id');
    }

    // Relation générale consultations (alias pour compatibilité)
    public function consultations()
    {
        if ($this->role === 'doctor') {
            return $this->doctorConsultations();
        } elseif ($this->role === 'student') {
            return $this->studentConsultations();
        }
        
        // Pour les admins ou autres rôles, retourner une relation vide
        return $this->hasMany(MedicalConsultation::class, 'id')->whereNull('id');
    }

    // === NOUVELLES RELATIONS POUR LES CRÉNEAUX ET RENDEZ-VOUS ===
  public function appointments()
    {
        if ($this->role === 'doctor') {
            return $this->doctorAppointments();
        } elseif ($this->role === 'student') {
            return $this->studentAppointments();
        }
        
        // Pour les admins ou autres rôles, retourner une relation vide
        return $this->hasMany(Appointment::class, 'id')->whereNull('id');
    }
    /**
     * Relations pour les MÉDECINS
     */
    public function doctorSlots()
    {
        return $this->hasMany(DoctorSlot::class, 'doctor_id');
    }

    public function doctorAppointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function availableSlots()
    {
        return $this->hasMany(DoctorSlot::class, 'doctor_id')
                    ->where('is_available', true)
                    ->where('start_time', '>', now());
    }

    public function upcomingAppointments()
    {
        return $this->doctorAppointments()
                    ->where('status', 'scheduled')
                    ->where('appointment_date', '>=', now())
                    ->orderBy('appointment_date');
    }

    public function todayAppointments()
    {
        return $this->doctorAppointments()
                    ->whereDate('appointment_date', today())
                    ->where('status', 'scheduled')
                    ->orderBy('appointment_date');
    }

    /**
     * Relations pour les ÉTUDIANTS
     */
    public function studentAppointments()
    {
        return $this->hasMany(Appointment::class, 'student_id');
    }

    public function upcomingStudentAppointments()
    {
        return $this->studentAppointments()
                    ->where('status', 'scheduled')
                    ->where('appointment_date', '>=', now())
                    ->orderBy('appointment_date');
    }

    public function pastStudentAppointments()
    {
        return $this->studentAppointments()
                    ->where('status', 'completed')
                    ->orderBy('appointment_date', 'desc');
    }

    // === MÉTHODES UTILITAIRES EXISTANTES ===
    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function isDoctor()
    {
        return $this->role === 'doctor';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPendingDoctor()
    {
        return $this->isDoctor() && $this->status === 'pending';
    }

    public function isActiveDoctor()
    {
        return $this->isDoctor() && $this->status === 'active';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

    // === NOUVELLES MÉTHODES UTILITAIRES ===

    /**
     * Vérifie si l'utilisateur peut prendre des rendez-vous
     */
    public function canBookAppointments()
    {
        return $this->isStudent() && !$this->isSuspended();
    }

    /**
     * Vérifie si l'utilisateur peut gérer des créneaux
     */
    public function canManageSlots()
    {
        return $this->isActiveDoctor();
    }

    /**
     * Statistiques pour le tableau de bord médecin
     */
    public function getDoctorStats()
    {
        if (!$this->isDoctor()) {
            return null;
        }

        return [
            'total_slots' => $this->doctorSlots()->count(),
            'available_slots' => $this->availableSlots()->count(),
            'total_appointments' => $this->doctorAppointments()->count(),
            'today_appointments' => $this->todayAppointments()->count(),
            'upcoming_appointments' => $this->upcomingAppointments()->count(),
        ];
    }

    /**
     * Statistiques pour le tableau de bord étudiant
     */
    public function getStudentStats()
    {
        if (!$this->isStudent()) {
            return null;
        }

        return [
            'total_appointments' => $this->studentAppointments()->count(),
            'upcoming_appointments' => $this->upcomingStudentAppointments()->count(),
            'past_appointments' => $this->pastStudentAppointments()->count(),
            'unread_messages' => $this->receivedMessages()->where('is_read', false)->count(),
            'medical_reports' => $this->studentConsultations()->whereNotNull('diagnosis')->count(),
        ];
    }

    /**
     * Récupère les médecins actifs pour la prise de RDV
     */
    public static function getActiveDoctors()
    {
        return static::where('role', 'doctor')
                    ->where('status', 'active')
                    ->withCount(['availableSlots'])
                    ->orderBy('name')
                    ->get();
    }

    /**
     * Format d'affichage pour les sélecteurs
     */
    public function getDisplayNameAttribute()
    {
        if ($this->isDoctor()) {
            return "Dr. {$this->name}" . ($this->specialty ? " - {$this->specialty}" : '');
        }
        
        return $this->name;
    }

    // === ALIAS POUR COMPATIBILITÉ ===
    
    /**
     * Alias pour medicalConsultations (pour le dashboard)
     */
    public function getMedicalConsultationsAttribute()
    {
        return $this->studentConsultations();
    }
}