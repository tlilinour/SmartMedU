<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MedicalConsultation;
use App\Models\Message;
use App\Models\DoctorSlot;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Statistiques des consultations
        $consultationsCount = MedicalConsultation::where('doctor_id', $user->id)->count();
        $todayConsultations = MedicalConsultation::where('doctor_id', $user->id)
            ->whereDate('consultation_date', today())
            ->count();
        
        // Messages non lus - CORRIGÉ
        $unreadEmails = Message::where('to_user_id', $user->id)
            ->where('is_read', false)
            ->count();
        
        // Rendez-vous à venir - CORRIGÉ
        $upcomingAppointments = Appointment::where('doctor_id', $user->id)
            ->where('status', 'scheduled')
            ->where('appointment_date', '>=', now())
            ->count();

        // Créneaux disponibles aujourd'hui
        $availableSlots = DoctorSlot::where('doctor_id', $user->id)
            ->where('is_available', true)
            ->whereDate('start_time', today())
            ->count();

        return view('doctor.dashboard', compact(
            'consultationsCount', 
            'todayConsultations', 
            'unreadEmails',
            'upcomingAppointments',
            'availableSlots'
        ));
    }

    // GESTION DES CRÉNEAUX
    public function scheduleSlots()
    {
        $doctor = Auth::user();
        $timeSlots = DoctorSlot::where('doctor_id', $doctor->id)
            ->orderBy('start_time', 'asc')
            ->get();
            
        $totalSlots = $timeSlots->count();
        $availableSlots = $timeSlots->where('is_available', true)->count();
        $bookedSlots = $timeSlots->where('is_available', false)->count();
        $thisWeekSlots = $timeSlots->whereBetween('start_time', [now(), now()->addWeek()])->count();

        return view('doctor.schedule-slots', compact(
            'timeSlots', 
            'totalSlots', 
            'availableSlots', 
            'bookedSlots', 
            'thisWeekSlots'
        ));
    }

    public function storeScheduleSlot(Request $request)
    {
        $request->validate([
            'start_time' => 'required|date|after:now',
            'duration' => 'required|integer|min:15|max:120'
        ]);

        $endTime = \Carbon\Carbon::parse($request->start_time)->addMinutes($request->duration);

        DoctorSlot::create([
            'doctor_id' => Auth::id(),
            'start_time' => $request->start_time,
            'end_time' => $endTime,
            'duration' => $request->duration,
            'is_available' => true
        ]);

        return redirect()->route('doctor.schedule-slots')
            ->with('success', 'Créneau ajouté avec succès!');
    }

    public function updateScheduleSlot(Request $request, DoctorSlot $slot)
    {
        if ($slot->doctor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'start_time' => 'required|date',
            'duration' => 'required|integer|min:15|max:120'
        ]);

        $endTime = \Carbon\Carbon::parse($request->start_time)->addMinutes($request->duration);

        $slot->update([
            'start_time' => $request->start_time,
            'end_time' => $endTime,
            'duration' => $request->duration
        ]);

        return redirect()->route('doctor.schedule-slots')
            ->with('success', 'Créneau modifié avec succès!');
    }

    public function deleteScheduleSlot(DoctorSlot $slot)
    {
        if ($slot->doctor_id !== Auth::id()) {
            abort(403);
        }

        if (!$slot->is_available) {
            return redirect()->back()->with('error', 'Impossible de supprimer un créneau réservé.');
        }

        $slot->delete();

        return redirect()->route('doctor.schedule-slots')
            ->with('success', 'Créneau supprimé avec succès!');
    }

    // MES RENDEZ-VOUS
    public function myAppointments(Request $request)
    {
        $doctor = Auth::user();
        $filter = $request->get('filter', 'all');
        
        $query = Appointment::where('doctor_id', $doctor->id)
            ->with('student');
            
        switch($filter) {
            case 'today':
                $query->whereDate('appointment_date', today());
                break;
            case 'upcoming':
                $query->where('appointment_date', '>=', now())
                      ->where('status', 'scheduled');
                break;
        }
            
        $appointments = $query->orderBy('appointment_date', 'asc')->paginate(10);
        
        $allAppointments = Appointment::where('doctor_id', $doctor->id)->get();
        $todayAppointments = $allAppointments->where('appointment_date', '>=', today()->startOfDay())
                                            ->where('appointment_date', '<=', today()->endOfDay());
        $upcomingAppointments = $allAppointments->where('appointment_date', '>', now())
                                              ->where('status', 'scheduled');

        return view('doctor.my-appointments', compact(
            'appointments', 
            'filter',
            'allAppointments',
            'todayAppointments', 
            'upcomingAppointments'
        ));
    }

    public function showAppointment(Appointment $appointment)
    {
        if ($appointment->doctor_id !== Auth::id()) {
            abort(403);
        }
        
        return view('doctor.appointment-show', compact('appointment'));
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        if ($appointment->doctor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:completed,cancelled',
            'diagnosis' => 'nullable|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $appointment->update([
            'status' => $request->status,
            'diagnosis' => $request->diagnosis,
            'prescription' => $request->prescription,
            'notes' => $request->notes
        ]);

        return redirect()->route('doctor.my-appointments')
            ->with('success', 'Statut du rendez-vous mis à jour!');
    }

    // CONSULTATIONS
    public function consultations()
    {
        $doctor = Auth::user();
        $consultations = MedicalConsultation::where('doctor_id', $doctor->id)
            ->with('student')
            ->orderBy('consultation_date', 'desc') // CORRIGÉ: consultation_date au lieu de visit_date
            ->paginate(10);

        return view('doctor.consultations', compact('consultations'));
    }

    public function showConsultation(MedicalConsultation $consultation)
    {
        if ($consultation->doctor_id !== Auth::id()) {
            abort(403);
        }
        
        return view('doctor.consultation-show', compact('consultation'));
    }

    public function updateConsultation(Request $request, MedicalConsultation $consultation)
    {
        if ($consultation->doctor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'diagnosis' => 'nullable|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $consultation->update($request->all());

        return redirect()->route('doctor.consultations.show', $consultation)
            ->with('success', 'Consultation mise à jour avec succès!');
    }

    // RAPPORTS MÉDICAUX - CORRIGÉ
    public function medicalReports()
    {
        $doctor = Auth::user();
        
        $consultations = MedicalConsultation::where('doctor_id', $doctor->id)
            ->whereNotNull('diagnosis')
            ->with('student')
            ->orderBy('consultation_date', 'desc')
            ->paginate(10);

        return view('doctor.medical-reports', compact('consultations'));
    }

    public function createMedicalReport(MedicalConsultation $consultation)
    {
        if ($consultation->doctor_id !== Auth::id()) {
            abort(403);
        }
        
        return view('doctor.medical-reports-create', compact('consultation'));
    }

    public function storeMedicalReport(Request $request, MedicalConsultation $consultation)
    {
        if ($consultation->doctor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'diagnosis' => 'required|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $consultation->update($request->all());

        return redirect()->route('doctor.medical-reports')
            ->with('success', 'Compte-rendu médical enregistré!');
    }

    public function generateReportPdf(MedicalConsultation $consultation)
    {
        if ($consultation->doctor_id !== Auth::id()) {
            abort(403);
        }

        return view('doctor.report-pdf', compact('consultation'));
    }

    // MESSAGERIE - COMPLÈTEMENT CORRIGÉE
    public function messages()
    {
        $doctor = Auth::user();
        
        // CORRECTION: Utiliser from_user_id et to_user_id
        $receivedMessages = Message::with('sender')
            ->where('to_user_id', $doctor->id) // CORRIGÉ
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $sentMessages = Message::with('receiver')
            ->where('from_user_id', $doctor->id) // CORRIGÉ
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $unreadCount = Message::where('to_user_id', $doctor->id) // CORRIGÉ
            ->where('is_read', false) // CORRIGÉ
            ->count();

        return view('doctor.messages', compact(
            'receivedMessages', 
            'sentMessages', 
            'unreadCount'
        ));
    }

    public function createMessage()
{
    $doctor = Auth::user();
    
    // Maintenant ça fonctionne avec la relation appointments()
    $patients = User::where('role', 'student')
        ->whereHas('appointments', function($query) use ($doctor) {
            $query->where('doctor_id', $doctor->id);
        })
        ->get();

    // Administrateurs
    $admins = User::where('role', 'admin')->get();
    
    return view('doctor.message-create', compact('patients', 'admins'));
}
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        // CORRECTION COMPLÈTE avec la bonne structure
        Message::create([
            'from_user_id' => Auth::id(),      // CORRIGÉ
            'to_user_id' => $request->receiver_id, // CORRIGÉ
            'subject' => $request->subject,
            'content' => $request->content,
            'is_read' => false                 // CORRIGÉ
        ]);

        return redirect()->route('doctor.messages')
            ->with('success', 'Message envoyé avec succès!');
    }

    // NOTIFICATIONS
    public function notifications()
{
    // Solution temporaire - retourner une vue vide
    $notifications = collect(); // Collection vide
    
    return view('doctor.notifications', compact('notifications'))
        ->with('info', 'Le système de notifications sera bientôt disponible.');
}
}