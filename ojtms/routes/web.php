<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController, AdminController, FacultyController,
    StudentController, DocumentController, DTRController,
    CalendarController, IncidentController, ReflectionController,
    AIChatController, AnalyticsController, LandingController, CMSController
};

// Landing Page Route
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/recover', [AuthController::class, 'showRecover']);
Route::post('/recover', [AuthController::class, 'recover']);

// Admin Routes
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('/users', AdminController::class);
    Route::get('/reports', [AdminController::class, 'reports']);
    
    // CMS Management Routes
    Route::get('/cms', [CMSController::class, 'index'])->name('cms.index');
    Route::post('/cms/settings', [CMSController::class, 'updateSettings'])->name('cms.settings.update');
    Route::get('/cms/announcements', [CMSController::class, 'announcements'])->name('cms.announcements');
    Route::post('/cms/announcements', [CMSController::class, 'storeAnnouncement'])->name('cms.announcements.store');
    Route::delete('/cms/announcements/{announcement}', [CMSController::class, 'destroyAnnouncement'])->name('cms.announcements.destroy');
    Route::post('/cms/announcements/{announcement}/toggle', [CMSController::class, 'toggleAnnouncement'])->name('cms.announcements.toggle');
});

// Faculty Routes
Route::middleware('faculty')->prefix('faculty')->group(function () {
    Route::get('/dashboard', [FacultyController::class, 'dashboard'])->name('faculty.dashboard');
    Route::get('/students', [FacultyController::class, 'students']);
    Route::get('/students/{id}', [FacultyController::class, 'showStudent']);
    Route::get('/documents', [FacultyController::class, 'documentsIndex']);
    Route::post('/documents/{document}/approve', [FacultyController::class, 'approveDocument']);
    Route::post('/documents/{document}/reject', [FacultyController::class, 'rejectDocument']);
    Route::post('/documents/{document}/unlock', [FacultyController::class, 'unlockDocument']);
    Route::get('/incidents', [FacultyController::class, 'incidentsIndex']);
    Route::post('/incidents/{incident}/update', [FacultyController::class, 'updateIncident']);
    Route::get('/analytics', [AnalyticsController::class, 'index']);
});

// Student Routes
Route::middleware('student')->prefix('student')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/documents', [StudentController::class, 'documentsIndex']);
    Route::get('/documents/upload', [StudentController::class, 'documentsUpload']);
    Route::get('/dtr', [StudentController::class, 'dtrIndex']);
    Route::get('/dtr/create', [StudentController::class, 'dtrCreate']);
    Route::post('/dtr', [StudentController::class, 'dtrStore']);
    Route::get('/calendar', [StudentController::class, 'calendarIndex']);
    Route::get('/incidents', [StudentController::class, 'incidentsIndex']);
    Route::get('/incidents/create', [StudentController::class, 'incidentsCreate']);
    Route::post('/incidents', [StudentController::class, 'incidentsStore']);
    Route::get('/reflections', [StudentController::class, 'reflectionsIndex']);
    Route::get('/reflections/create', [StudentController::class, 'reflectionsCreate']);
    Route::post('/reflections', [StudentController::class, 'reflectionsStore']);
    Route::get('/chat', [AIChatController::class, 'show']);
    Route::post('/chat', [AIChatController::class, 'ask']);
});

