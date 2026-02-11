<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MedicalConsultation;
use App\Models\Message;
use App\Models\Appointment;
use App\Models\DoctorSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_students' => User::where('role', 'student')->count(),
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'pending_doctors' => User::where('role', 'doctor')->where('status', 'pending')->count(),
        ];

        $recentDoctors = User::where('role', 'doctor')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentDoctors'));
    }

    // GESTION DES UTILISATEURS
    public function usersManagement(Request $request)
    {
        $role = $request->get('role', 'all');
        $search = $request->get('search');
        
        $query = User::query();
        
        if ($role !== 'all') {
            $query->where('role', $role);
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total_students' => User::where('role', 'student')->count(),
            'total_doctors' => User::where('role', 'doctor')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'pending_doctors' => User::where('role', 'doctor')->where('status', 'pending')->count(),
        ];

        return view('admin.users-management', compact('users', 'stats', 'role', 'search'));
    }

    public function createUser()
    {
        return view('admin.user-create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:student,doctor,admin',
            'password' => 'required|min:8|confirmed',
            'specialty' => 'nullable|string|max:255',
            'medical_license' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'status' => $request->role === 'doctor' ? 'pending' : 'active',
        ];

        // Ajouter les champs spécifiques aux médecins
        if ($request->role === 'doctor') {
            $userData['specialty'] = $request->specialty;
            $userData['medical_license'] = $request->medical_license;
            $userData['bio'] = $request->bio;
        }

        User::create($userData);

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur créé avec succès!');
    }

    public function editUser(User $user)
    {
        return view('admin.user-edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:student,doctor,admin',
            'status' => 'required|in:active,suspended,pending',
            'password' => 'nullable|min:8|confirmed',
            'specialty' => 'nullable|string|max:255',
            'medical_license' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'email', 'role', 'status', 'specialty', 'medical_license', 'bio']);
        
        // Mettre à jour le mot de passe seulement si fourni
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur modifié avec succès!');
    }

    public function approveUser(User $user)
    {
        $user->update(['status' => 'active']);

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur approuvé avec succès!');
    }

    public function suspendUser(User $user)
    {
        $user->update(['status' => 'suspended']);

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur suspendu avec succès!');
    }

    public function activateUser(User $user)
    {
        $user->update(['status' => 'active']);

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur activé avec succès!');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur supprimé avec succès!');
    }

    public function restoreUser($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('admin.users')
            ->with('success', 'Utilisateur restauré avec succès!');
    }

    // SUPERVISION GÉNÉRALE
    public function supervision()
    {
        $metrics = [
            'total_users' => User::count(),
            'total_appointments' => Appointment::count(),
            'total_messages' => Message::count(),
            'total_reports' => MedicalConsultation::whereNotNull('diagnosis')->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'new_users_week' => User::where('created_at', '>=', now()->subWeek())->count(),
            'active_doctors' => User::where('role', 'doctor')->where('status', 'active')->count(),
            'fill_rate' => $this->calculateFillRate(),
        ];

        $recentActivities = collect();

        return view('admin.supervision', compact('metrics', 'recentActivities'));
    }

    private function calculateFillRate()
    {
        $totalSlots = DoctorSlot::count();
        $bookedSlots = DoctorSlot::where('is_available', false)->count();
        
        if ($totalSlots === 0) return 0;
        
        return round(($bookedSlots / $totalSlots) * 100, 1);
    }

    // RAPPORTS ET STATISTIQUES
    public function reportsStatistics(Request $request)
    {
        $period = $request->get('period', 'month');
        
        $stats = $this->generateStatistics($period);

        return view('admin.reports-statistics', compact('stats', 'period'));
    }

    private function generateStatistics($period)
    {
        switch($period) {
            case 'week':
                $startDate = now()->subWeek();
                break;
            case 'month':
                $startDate = now()->subMonth();
                break;
            case 'year':
                $startDate = now()->subYear();
                break;
            default:
                $startDate = now()->subMonth();
                break;
        }

        return [
            'new_users' => User::where('created_at', '>=', $startDate)->count(),
            'total_appointments' => Appointment::where('created_at', '>=', $startDate)->count(),
            'completed_appointments' => Appointment::where('status', 'completed')
                ->where('created_at', '>=', $startDate)->count(),
            'revenue' => $this->calculateRevenue($startDate),
            'popular_doctors' => $this->getPopularDoctors($startDate),
            'busiest_days' => $this->getBusiestDays($startDate),
        ];
    }

    private function calculateRevenue($startDate)
    {
        return 0;
    }

    private function getPopularDoctors($startDate)
    {
        return User::where('role', 'doctor')
            ->withCount(['appointments' => function($query) use ($startDate) {
                $query->where('created_at', '>=', $startDate);
            }])
            ->orderBy('appointments_count', 'desc')
            ->take(5)
            ->get();
    }

    private function getBusiestDays($startDate)
    {
        return Appointment::where('created_at', '>=', $startDate)
            ->select(DB::raw('DAYNAME(created_at) as day, COUNT(*) as count'))
            ->groupBy('day')
            ->orderBy('count', 'desc')
            ->get();
    }

    // GESTION DES PLANNINGS (URGENCE)
    public function scheduleManagement()
    {
        // Récupérer tous les créneaux
        $allSlots = DoctorSlot::with(['doctor', 'appointment.student'])
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        // Créneaux d'aujourd'hui
        $todaySlots = DoctorSlot::with(['doctor', 'appointment.student'])
            ->whereDate('start_time', today())
            ->orderBy('start_time', 'asc')
            ->get();

        // Médecins actifs
        $doctors = User::where('role', 'doctor')
            ->where('status', 'active')
            ->get();

        // Statistiques
        $totalSlots = DoctorSlot::count();
        $availableSlots = DoctorSlot::where('is_available', true)->count();
        $bookedSlots = DoctorSlot::where('is_available', false)->count();
        $thisWeekSlots = DoctorSlot::whereBetween('start_time', [now(), now()->addWeek()])->count();

        return view('admin.schedule-management', compact(
            'allSlots',
            'todaySlots',
            'doctors',
            'totalSlots',
            'availableSlots',
            'bookedSlots',
            'thisWeekSlots'
        ));
    }

    public function updateSchedule(Request $request)
    {
        $request->validate([
            'slot_id' => 'required|exists:doctor_slots,id',
            'action' => 'required|in:cancel,modify'
        ]);

        $slot = DoctorSlot::findOrFail($request->slot_id);

        if ($request->action === 'cancel') {
            if (!$slot->is_available) {
                Appointment::where('slot_id', $slot->id)->update(['status' => 'cancelled']);
            }
            $slot->delete();
            
            return redirect()->back()->with('success', 'Créneau annulé avec succès!');
        }

        return redirect()->back()->with('info', 'Fonctionnalité de modification à implémenter.');
    }

    // MODÉRATION DES MESSAGES
    public function messageModeration(Request $request)
    {
        $filter = $request->get('filter', 'all');
        
        $query = Message::with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc');

        // Appliquer les filtres
        switch ($filter) {
            case 'pending':
                $query->where(function($q) {
                    $q->where('moderation_status', 'pending')
                      ->orWhereNull('moderation_status');
                });
                break;
            case 'suspicious':
                $query->where('is_suspicious', true);
                break;
            case 'approved':
                $query->where('moderation_status', 'approved');
                break;
            case 'today':
                $query->whereDate('created_at', today());
                break;
        }

        $messages = $query->paginate(15);

        // Statistiques
        $totalMessages = Message::count();
        $pendingModeration = Message::where(function($q) {
            $q->where('moderation_status', 'pending')
              ->orWhereNull('moderation_status');
        })->count();
        $suspiciousMessages = Message::where('is_suspicious', true)->count();
        $approvedMessages = Message::where('moderation_status', 'approved')->count();

        return view('admin.message-moderation', compact(
            'messages',
            'totalMessages',
            'pendingModeration',
            'suspiciousMessages',
            'approvedMessages',
            'filter'
        ));
    }

    public function approveMessage(Request $request, Message $message)
    {
        try {
            // Vérifier si les colonnes existent, sinon utiliser des valeurs par défaut
            $updateData = [
                'moderator_id' => Auth::id(),
            ];

            // Vérifier et mettre à jour seulement les colonnes qui existent
            if (\Schema::hasColumn('messages', 'moderation_status')) {
                $updateData['moderation_status'] = 'approved';
            }
            
            if (\Schema::hasColumn('messages', 'moderated_at')) {
                $updateData['moderated_at'] = now();
            }
            
            if (\Schema::hasColumn('messages', 'is_suspicious')) {
                $updateData['is_suspicious'] = false;
            }

            $message->update($updateData);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Message approuvé avec succès'
                ]);
            }

            return redirect()->route('admin.message-moderation')
                ->with('success', 'Message approuvé avec succès');

        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('admin.message-moderation')
                ->with('error', 'Erreur lors de l\'approbation: ' . $e->getMessage());
        }
    }

    public function deleteMessage(Message $message)
    {
        try {
            $message->delete();
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }

    // FONCTIONNALITÉS EXISTANTES
    public function emails()
    {
        $emails = Message::where('receiver_id', auth()->id())
            ->orWhere('sender_id', auth()->id())
            ->with('sender', 'receiver')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.emails', compact('emails'));
    }

    public function createEmail()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('admin.email-create', compact('users'));
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'subject' => $request->subject,
            'content' => $request->content,
            'read' => false
        ]);

        return redirect()->route('admin.emails')->with('success', 'Email envoyé avec succès!');
    }

    public function consultations()
    {
        $consultations = MedicalConsultation::with('doctor', 'student')
            ->orderBy('visit_date', 'desc')
            ->paginate(15);

        return view('admin.consultations', compact('consultations'));
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function createConsultation()
    {
        $doctors = User::where('role', 'doctor')->where('status', 'active')->get();
        $students = User::where('role', 'student')->get();
        return view('admin.consultation-create', compact('doctors', 'students'));
    }

    public function storeConsultation(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'student_id' => 'required|exists:users,id',
            'visit_date' => 'required|date',
            'reason' => 'required|string'
        ]);

        MedicalConsultation::create($request->all());

        return redirect()->route('admin.consultations')->with('success', 'Consultation créée avec succès!');
    }

    public function showConsultation(MedicalConsultation $consultation)
    {
        return view('admin.consultation-show', compact('consultation'));
    }

    public function updateConsultation(Request $request, MedicalConsultation $consultation)
    {
        $request->validate([
            'diagnosis' => 'nullable|string',
            'prescription' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        $consultation->update($request->all());

        return redirect()->route('admin.consultations.show', $consultation)
            ->with('success', 'Consultation mise à jour avec succès!');
    }
}