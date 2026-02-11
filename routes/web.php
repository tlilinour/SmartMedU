<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Doctor\DoctorController;
use App\Http\Controllers\Admin\AdminController;

// Route racine
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes d'authentification BREEZE
Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);

// Routes d'inscription spécifiques
Route::get('/register/doctor', function () {
    return view('auth.register-doctor');
})->name('register.doctor');

Route::get('/register/admin', function () {
    return view('auth.register-admin');
})->name('register.admin');

// ✅ ROUTE DASHBOARD PAR DÉFAUT POUR BREEZE
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if (!$user) {
        return redirect('/login');
    }
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'doctor') {
        return redirect()->route('doctor.dashboard');
    } else {
        return redirect()->route('student.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// Route GET simple pour la déconnexion (alternative)
Route::get('/deconnexion', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout.simple');

// 👨‍🎓 ROUTES ÉTUDIANT - NOUVELLES FONCTIONNALITÉS
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    
    // Rendez-vous
    Route::get('/appointments', [StudentController::class, 'appointments'])->name('appointments');
    Route::get('/appointments/book', [StudentController::class, 'bookAppointment'])->name('appointments.book');
    Route::post('/appointments/store', [StudentController::class, 'storeAppointment'])->name('appointments.store');
    Route::put('/appointments/{appointment}/update', [StudentController::class, 'updateAppointment'])->name('appointments.update');
    Route::delete('/appointments/{appointment}/cancel', [StudentController::class, 'cancelAppointment'])->name('appointments.cancel');
    
    // Historique médical
    Route::get('/medical-history', [StudentController::class, 'medicalHistory'])->name('medical-history');
    Route::get('/medical-reports', [StudentController::class, 'medicalReports'])->name('medical-reports');
    Route::get('/medical-reports/{consultation}', [StudentController::class, 'showMedicalReport'])->name('medical-reports.show');
    
    // Messagerie
    Route::get('/messages', [StudentController::class, 'messages'])->name('messages');
    Route::get('/messages/create', [StudentController::class, 'createMessage'])->name('messages.create');
    Route::post('/messages/send', [StudentController::class, 'sendMessage'])->name('messages.send');
    Route::get('/messages/{message}', [StudentController::class, 'showMessage'])->name('messages.show');
    Route::delete('/messages/{message}', [StudentController::class, 'deleteMessage'])->name('messages.delete');
    
    // Chatbot IA
    Route::get('/chatbot', [StudentController::class, 'chatbot'])->name('chatbot');
    Route::post('/chatbot/send', [StudentController::class, 'chatWithBot'])->name('chatbot.send');
    
    // Notifications
    Route::get('/notifications', [StudentController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{notification}/mark-read', [StudentController::class, 'markNotificationAsRead'])->name('notifications.mark-read');
});

// 👨‍⚕️ ROUTES MÉDECIN - NOUVELLES FONCTIONNALITÉS
Route::middleware(['auth', 'doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    
    // Gestion de l'agenda
    Route::get('/schedule-slots', [DoctorController::class, 'scheduleSlots'])->name('schedule-slots');
    Route::post('/schedule-slots/store', [DoctorController::class, 'storeScheduleSlot'])->name('schedule-slots.store');
    Route::put('/schedule-slots/{slot}/update', [DoctorController::class, 'updateScheduleSlot'])->name('schedule-slots.update');
    Route::delete('/schedule-slots/{slot}/delete', [DoctorController::class, 'deleteScheduleSlot'])->name('schedule-slots.delete');
    
    // Mes rendez-vous
    Route::get('/my-appointments', [DoctorController::class, 'myAppointments'])->name('my-appointments');
    Route::get('/appointments/{appointment}', [DoctorController::class, 'showAppointment'])->name('appointments.show');
    Route::put('/appointments/{appointment}/update-status', [DoctorController::class, 'updateAppointmentStatus'])->name('appointments.update-status');
    
    // Gestion des consultations
    Route::get('/consultations', [DoctorController::class, 'consultations'])->name('consultations');
    Route::get('/consultations/{consultation}', [DoctorController::class, 'showConsultation'])->name('consultations.show');
    Route::put('/consultations/{consultation}', [DoctorController::class, 'updateConsultation'])->name('consultations.update');
    
    // Comptes-rendus médicaux
    Route::get('/medical-reports', [DoctorController::class, 'medicalReports'])->name('medical-reports');
    Route::get('/medical-reports/create/{consultation}', [DoctorController::class, 'createMedicalReport'])->name('medical-reports.create');
    Route::post('/medical-reports/store/{consultation}', [DoctorController::class, 'storeMedicalReport'])->name('medical-reports.store');
    Route::get('/medical-reports/{consultation}/generate-pdf', [DoctorController::class, 'generateReportPdf'])->name('medical-reports.generate-pdf');
    
    // Messagerie
    Route::get('/messages', [DoctorController::class, 'messages'])->name('messages');
    Route::get('/messages/create', [DoctorController::class, 'createMessage'])->name('messages.create');
    Route::post('/messages/send', [DoctorController::class, 'sendMessage'])->name('messages.send');
    Route::get('/messages/{message}', [DoctorController::class, 'showMessage'])->name('messages.show');
    
    // Notifications
    Route::get('/notifications', [DoctorController::class, 'notifications'])->name('notifications');
});

// 👨‍💼 ROUTES ADMINISTRATEUR - CORRIGÉES COMPLÈTEMENT
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Tableau de bord
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // ✅ CORRECTION COMPLÈTE : GESTION DES UTILISATEURS
    Route::get('/users', [AdminController::class, 'usersManagement'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::post('/users/{user}/restore', [AdminController::class, 'restoreUser'])->name('users.restore');
    
    // ✅ CORRECTION : GESTION DES STATUTS
    Route::post('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{user}/suspend', [AdminController::class, 'suspendUser'])->name('users.suspend');
    Route::post('/users/{user}/activate', [AdminController::class, 'activateUser'])->name('users.activate');
    
    // Supervision générale
    Route::get('/supervision', [AdminController::class, 'supervision'])->name('supervision');
    
    // Rapports et statistiques
    Route::get('/reports-statistics', [AdminController::class, 'reportsStatistics'])->name('reports-statistics');
    
    Route::get('/reports', [AdminController::class, 'generateReport'])->name('reports.generate');
    
    // Gestion des plannings (urgence)
    Route::get('/schedule-management', [AdminController::class, 'scheduleManagement'])->name('schedule-management');
    Route::post('/schedule-management/update', [AdminController::class, 'updateSchedule'])->name('schedule-management.update');
    
    // Modération des messages
    Route::get('/message-moderation', [AdminController::class, 'messageModeration'])->name('message-moderation');
    Route::post('/messages/{message}/approve', [AdminController::class, 'approveMessage'])->name('messages.approve');
    Route::delete('/messages/{message}/delete', [AdminController::class, 'deleteMessage'])->name('messages.delete');
    
    // Emails
    Route::get('/emails', [AdminController::class, 'emails'])->name('emails');
    Route::get('/emails/create', [AdminController::class, 'createEmail'])->name('emails.create');
    Route::post('/emails/send', [AdminController::class, 'sendEmail'])->name('emails.send');
});

// Route de redirection
Route::get('/redirect', [HomeController::class, 'redirect'])->name('redirect');