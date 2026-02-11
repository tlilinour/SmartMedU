<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MedicalConsultation;
use App\Models\Message;
use App\Models\DoctorSlot;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Messages non lus
        $unreadMessages = Message::where('to_user_id', $user->id)
            ->where('is_read', false)
            ->count();
            
        // CORRECTION FINALE : Utiliser 'consultation_date'
        $recentVisits = MedicalConsultation::where('student_id', $user->id)
            ->with('doctor')
            ->orderBy('consultation_date', 'desc')  // ← 'consultation_date' ici
            ->take(5)
            ->get();

        return view('student.dashboard', compact('unreadMessages', 'recentVisits'));
    }

    // NOUVELLES FONCTIONNALITÉS RENDEZ-VOUS
    public function appointments(Request $request)
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'all');
        
        $query = Appointment::where('student_id', $user->id)
            ->with('doctor');
            
        switch($filter) {
            case 'upcoming':
                $query->where('appointment_date', '>=', now())
                      ->where('status', 'scheduled');
                break;
            case 'completed':
                $query->where('status', 'completed');
                break;
            case 'today':
                $query->whereDate('appointment_date', today());
                break;
        }
            
        $appointments = $query->orderBy('appointment_date', 'desc')->paginate(10);
        
        return view('student.my-appointments', compact('appointments', 'filter'));
    }

    public function bookAppointment()
    {
        $doctors = User::where('role', 'doctor')
            ->where('status', 'active')
            ->with(['availableSlots' => function($query) {
                $query->where('start_time', '>', now())
                      ->where('is_available', true);
            }])
            ->get();
            
        return view('student.book-appointment', compact('doctors'));
    }

    public function storeAppointment(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'slot_id' => 'required|exists:doctor_slots,id',
            'reason' => 'required|string|max:500'
        ]);

        $slot = DoctorSlot::findOrFail($request->slot_id);
        
        // Vérifier que le créneau est disponible
        if (!$slot->is_available) {
            return redirect()->back()->with('error', 'Ce créneau n\'est plus disponible.');
        }

        // Créer le rendez-vous
        $appointment = Appointment::create([
            'student_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'slot_id' => $request->slot_id,
            'appointment_date' => $slot->start_time,
            'reason' => $request->reason,
            'status' => 'scheduled'
        ]);

        // Marquer le créneau comme réservé
        $slot->update(['is_available' => false]);

        return redirect()->route('student.appointments')
            ->with('success', 'Rendez-vous pris avec succès!');
    }

    public function updateAppointment(Request $request, Appointment $appointment)
    {
        // Vérifier que l'étudiant est propriétaire du RDV
        if ($appointment->student_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $appointment->update(['reason' => $request->reason]);

        return redirect()->route('student.appointments')
            ->with('success', 'Rendez-vous modifié avec succès!');
    }

    public function cancelAppointment(Appointment $appointment)
    {
        // Vérifier que l'étudiant est propriétaire du RDV
        if ($appointment->student_id !== Auth::id()) {
            abort(403);
        }

        // Libérer le créneau
        $appointment->slot->update(['is_available' => true]);
        
        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('student.appointments')
            ->with('success', 'Rendez-vous annulé avec succès!');
    }

    // MESSAGERIE (CORRIGÉE)
    // MESSAGERIE (CORRIGÉE AVEC LES BONS NOMS DE COLONNES)
public function messages()
{
    $user = Auth::user();
    
    // Messages reçus par l'étudiant (ceux où l'étudiant est le destinataire)
    $receivedMessages = Message::where('to_user_id', $user->id)
        ->with('sender') // Relation sender = from_user_id
        ->orderBy('created_at', 'desc')
        ->get();
    
    // Messages envoyés par l'étudiant (ceux où l'étudiant est l'expéditeur)
    $sentMessages = Message::where('from_user_id', $user->id)
        ->with('receiver') // Relation receiver = to_user_id
        ->orderBy('created_at', 'desc')
        ->get();

    return view('student.messages', [
        'messages' => $receivedMessages,
        'sentMessages' => $sentMessages
    ]);
}

public function createMessage()
{
    $doctors = User::where('role', 'doctor')->where('status', 'active')->get();
    $admins = User::where('role', 'admin')->get();
    
    return view('student.message-create', compact('doctors', 'admins'));
}

public function sendMessage(Request $request)
{
    $request->validate([
        'receiver_id' => 'required|exists:users,id',
        'subject' => 'required|string|max:255',
        'content' => 'required|string'
    ]);

    Message::create([
        'from_user_id' => Auth::id(),    // Votre colonne
        'to_user_id' => $request->receiver_id, // Votre colonne
        'subject' => $request->subject,
        'content' => $request->content,
        'is_read' => false
    ]);

    return redirect()->route('student.messages')
        ->with('success', 'Message envoyé avec succès!');
}

public function showMessage(Message $message)
{
    // Vérifier que l'étudiant est autorisé à voir ce message
    if ($message->to_user_id !== Auth::id() && $message->from_user_id !== Auth::id()) {
        abort(403);
    }

    // Marquer comme lu si c'est un message reçu
    if ($message->to_user_id === Auth::id() && !$message->is_read) {
        $message->update(['is_read' => true]);
    }

    return view('student.message-show', compact('message'));
}

public function deleteMessage(Message $message)
{
    // Vérifier que l'étudiant est propriétaire du message
    if ($message->from_user_id !== Auth::id() && $message->to_user_id !== Auth::id()) {
        abort(403);
    }

    $message->delete();

    return redirect()->route('student.messages')
        ->with('success', 'Message supprimé avec succès!');
}

    // HISTORIQUE MÉDICAL (CORRIGÉ)
    public function medicalHistory()
    {
        $user = Auth::user();
        $visits = MedicalConsultation::where('student_id', $user->id)
            ->with('doctor')
            ->orderBy('consultation_date', 'desc')  // ← 'consultation_date' ici
            ->get();

        return view('student.medical-history', compact('visits'));
    }

    // COMPTES-RENDUS MÉDICAUX (CORRIGÉ)
    public function medicalReports()
    {
        $user = Auth::user();
        $reports = MedicalConsultation::where('student_id', $user->id)
            ->whereNotNull('diagnosis')
            ->with('doctor')
            ->orderBy('consultation_date', 'desc')  // ← 'consultation_date' ici
            ->paginate(10);
            
        return view('student.medical-reports', compact('reports'));
    }

    public function showMedicalReport(MedicalConsultation $consultation)
    {
        // Vérifier que l'étudiant est propriétaire du compte-rendu
        if ($consultation->student_id !== Auth::id()) {
            abort(403);
        }
        
        return view('student.medical-report-show', compact('consultation'));
    }

    // CHATBOT IA (existant)
    // CHATBOT IA - CORRIGÉ
public function chatbot()
    {
        $user = Auth::user();
        
        // Si vous avez un modèle Conversation, utilisez-le, sinon on passe un tableau vide
        $conversations = []; // Tableau vide temporaire
        
        return view('student.chatbot', compact('conversations'));
    }

    public function chatWithBot(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        // Logique du chatbot
        $userMessage = strtolower(trim($request->message));
        $response = $this->generateBotResponse($userMessage);

        return response()->json([
            'response' => $response,
            'timestamp' => now()->format('H:i')
        ]);
    }

    private function generateBotResponse($userMessage)
    {
        $responses = [
            'alimentation' => [
                "Pour rester en forme, privilégiez une alimentation équilibrée :\n\n• Fruits et légumes frais (5 portions par jour)\n• Céréales complètes (riz, pâtes, pain complet)\n• Protéines maigres (poisson, poulet, légumineuses)\n• Produits laitiers pauvres en matières grasses\n• Buvez au moins 1,5L d'eau par jour\n• Limitez le sucre, le sel et les graisses saturées",
                "Une alimentation saine comprend :\n\n🍎 Fruits et légumes variés\n🥦 Fibres alimentaires\n🐟 Oméga-3 (poissons gras)\n💧 Hydratation régulière\n⚡ Évitez les produits ultra-transformés\n\nConseil : Prenez le temps de manger et mastiquez bien !"
            ],
            'sommeil' => [
                "Pour mieux dormir :\n\n🌙 Couchez-vous à heure régulière\n📵 Évitez les écrans 1h avant le coucher\n🍵 Pas de caféine après 16h\n🛀 Détente avec un bain chaud\n📚 Lecture légère au lit\n🌡️ Chambre à 18-20°C\n😴 7-9h de sommeil recommandées",
                "Améliorez votre sommeil :\n\n• Routine du coucher régulière\n• Chambre calme, sombre et fraîche\n• Pas de sport intense le soir\n• Évitez les repas lourds au dîner\n• Techniques de relaxation (respiration)"
            ],
            'stress' => [
                "Pour gérer le stress des examens :\n\n📅 Planifiez vos révisions\n🎯 Objectifs réalistes\n🧘‍♂️ Pauses régulières\n💪 Activité physique modérée\n😴 Sommeil de qualité\n🍎 Alimentation équilibrée\n🎵 Musique relaxante\n👥 Parlez-en à vos proches",
                "Techniques anti-stress :\n\n• Respiration profonde (5 secondes inspiration/expiration)\n• Méditation 10 minutes par jour\n• Marche en pleine nature\n• Limitation des réseaux sociaux\n• Moments de détente obligatoires"
            ],
            'appointment' => [
                "Pour prendre rendez-vous :\n\n📅 Allez dans 'Prendre RDV' sur votre tableau de bord\n👨‍⚕️ Choisissez un médecin disponible\n🕒 Sélectionnez un créneau qui vous convient\n📝 Précisez la raison de votre consultation\n✅ Confirmez votre rendez-vous\n\nVous recevrez un rappel par notification !",
                "Comment consulter :\n\n1. Connectez-vous à votre espace\n2. Section 'Prendre RDV'\n3. Choix du médecin et créneau\n4. Description des symptômes\n5. Confirmation\n\nAnnulation possible jusqu'à 24h avant."
            ],
            'symptom' => [
                "Je vous recommande de consulter un médecin pour une évaluation précise de vos symptômes. En attendant :\n\n• Reposez-vous bien\n• Hydratez-vous suffisamment\n• Surveillez votre température\n• Notez l'évolution de vos symptômes\n• Évitez l'automédication",
                "Pour des symptômes persistants, prenez rendez-vous avec un médecin via la section 'Prendre RDV'.\n\n⚠️ En cas d'urgence (difficulté respiratoire, douleur thoracique, etc.), appelez le 15 immédiatement !"
            ],
            'covid' => [
                "Symptômes courants du COVID-19 :\n\n🤒 Fièvre\n😷 Toux sèche\n😩 Fatigue\n👃 Perte goût/odorat\n🤧 Maux de gorge\n💪 Courbatures\n\nSi symptômes :\n• Isolez-vous\n• Testez-vous\n• Consultez un médecin\n• Port du masque",
                "En cas de suspicion COVID :\n\n• Faites un test antigénique ou PCR\n• Restez à domicile\n• Hydratez-vous bien\n• Surveillez votre saturation\n• Contactez votre médecin\n• Suivez les consignes sanitaires"
            ],
            'immunitaire' => [
                "Pour renforcer votre système immunitaire :\n\n🛡️ Sommeil réparateur (7-9h)\n🍎 Alimentation riche en vitamines C, D, zinc\n🏃 Activité physique régulière\n😊 Gestion du stress\n💧 Hydratation optimale\n🚭 Pas de tabac\n🍷 Alcool avec modération",
                "Boostez vos défenses naturelles :\n\n• Vitamine C : agrumes, kiwi, poivrons\n• Vitamine D : soleil, poissons gras\n• Zinc : viande, légumineuses\n• Probiotiques : yaourt, kéfir\n• Activité modérée quotidienne"
            ],
            'urgence' => [
                "🚨 **URGENCE MÉDICALE** 🚨\n\nComposez immédiatement le **15** (SAMU) ou le **112** (urgence européen) si vous présentez :\n\n• Difficultés respiratoires\n• Douleur thoracique intense\n• Perte de connaissance\n• Hémorragie importante\n• Traumatisme crânien\n• Brûlure grave\n• Intoxication",
                "⚠️ **URGENCES VITALES** ⚠️\n\nAppelez le 15 sans tarder pour :\n• Crise d'asthme sévère\n• Suspicion d'AVC\n• Crise convulsive\n• Douleur abdominale aiguë\n• Tentative de suicide\n\nNe perdez pas de temps avec le chatbot !"
            ],
            'heure' => [
                "Nos services :\n\n🏥 **Médecins généralistes** : Lundi au Vendredi 8h-19h\n🏥 **Médecins spécialistes** : Selon leurs créneaux disponibles\n💬 **Chatbot IA** : Disponible 24h/24\n📧 **Messagerie** : Réponse sous 24h\n\nConsultez les disponibilités en direct sur 'Prendre RDV'",
                "Horaires de consultation :\n\n• Médecins : Lundi-Vendredi 8h-19h\n• Urgences : 24h/24 via le 15\n• Chatbot : Toujours disponible\n• Administration : Lun-Ven 9h-17h"
            ],
            'contact' => [
                "Contactez-nous :\n\n📧 **Email** : contact@smartmedu.tn\n📞 **Téléphone** : +216 XX XXX XXX\n💬 **Messagerie interne** : Via votre espace\n🏢 **Adresse** : [Votre adresse]\n⏰ **Secrétariat** : Lundi-Vendredi 8h-17h",
                "Canaux de communication :\n\n• Messagerie interne (prioritaire)\n• Email : contact@smartmedu.tn\n• Téléphone aux heures de bureau\n• Chatbot pour questions générales"
            ],
            'default' => [
                "Je suis là pour vous aider avec vos questions médicales générales. Pour des conseils personnalisés, veuillez consulter un médecin.\n\nJe peux vous aider avec :\n• Conseils nutrition et style de vie\n• Prise de rendez-vous\n• Questions générales santé\n• Informations pratiques\n• Gestion du stress",
                "Bonjour ! Je suis votre assistant santé IA. Posez-moi vos questions sur :\n\n🍎 Nutrition et alimentation\n🏃 Style de vie sain\n📅 Prise de rendez-vous\n🏥 Informations médicales générales\n😊 Bien-être mental\n\n⚠️ Je ne remplace pas un médecin !"
            ]
        ];

        // Détection du type de question
        if (str_contains($userMessage, 'aliment') || str_contains($userMessage, 'manger') || str_contains($userMessage, 'regime') || str_contains($userMessage, 'nutrition') || str_contains($userMessage, 'forme')) {
            return $responses['alimentation'][array_rand($responses['alimentation'])];
        }
        elseif (str_contains($userMessage, 'dormir') || str_contains($userMessage, 'sommeil') || str_contains($userMessage, 'insomnie')) {
            return $responses['sommeil'][array_rand($responses['sommeil'])];
        }
        elseif (str_contains($userMessage, 'stress') || str_contains($userMessage, 'anxiété') || str_contains($userMessage, 'examen') || str_contains($userMessage, 'détente')) {
            return $responses['stress'][array_rand($responses['stress'])];
        }
        elseif (str_contains($userMessage, 'rendez-vous') || str_contains($userMessage, 'rdv') || str_contains($userMessage, 'consultation') || str_contains($userMessage, 'médecin') || str_contains($userMessage, 'docteur')) {
            return $responses['appointment'][array_rand($responses['appointment'])];
        }
        elseif (str_contains($userMessage, 'covid') || str_contains($userMessage, 'coronavirus')) {
            return $responses['covid'][array_rand($responses['covid'])];
        }
        elseif (str_contains($userMessage, 'immun') || str_contains($userMessage, 'défense') || str_contains($userMessage, 'résistance')) {
            return $responses['immunitaire'][array_rand($responses['immunitaire'])];
        }
        elseif (str_contains($userMessage, 'urgence') || str_contains($userMessage, 'urgent') || str_contains($userMessage, '15') || str_contains($userMessage, '112')) {
            return $responses['urgence'][array_rand($responses['urgence'])];
        }
        elseif (str_contains($userMessage, 'symptom') || str_contains($userMessage, 'malade') || str_contains($userMessage, 'fièvre') || str_contains($userMessage, 'douleur') || str_contains($userMessage, 'tousse') || str_contains($userMessage, 'rhume')) {
            return $responses['symptom'][array_rand($responses['symptom'])];
        }
        elseif (str_contains($userMessage, 'heure') || str_contains($userMessage, 'ouvert') || str_contains($userMessage, 'disponible') || str_contains($userMessage, 'horaire')) {
            return $responses['heure'][array_rand($responses['heure'])];
        }
        elseif (str_contains($userMessage, 'contact') || str_contains($userMessage, 'admin') || str_contains($userMessage, 'téléphone') || str_contains($userMessage, 'email') || str_contains($userMessage, 'appeler')) {
            return $responses['contact'][array_rand($responses['contact'])];
        }
        else {
            return $responses['default'][array_rand($responses['default'])];
        }
    }

    // NOTIFICATIONS
    public function notifications()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->orderBy('created_at', 'desc')->paginate(10);
        
        return view('student.notifications', compact('notifications'));
    }

    public function markNotificationAsRead($notificationId)
    {
        $notification = Auth::user()->notifications()->findOrFail($notificationId);
        $notification->markAsRead();
        
        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }
}