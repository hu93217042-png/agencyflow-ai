<?php
use App\Http\Controllers\Auth\{AuthenticatedSessionController,RegisteredUserController,PasswordResetLinkController,NewPasswordController};
use App\Http\Controllers\{DashboardController};
use App\Http\Controllers\Agency\{ClientController,ProjectController,TaskController,InvoiceController,TimeEntryController,MeetingController,FileController,AiController,TeamController};
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use Illuminate\Support\Facades\Route;

// ---- Auth ----
Route::middleware('guest')->group(function() {
    Route::get('register', [RegisteredUserController::class,'create'])->name('register');
    Route::post('register', [RegisteredUserController::class,'store']);
    Route::get('login', [AuthenticatedSessionController::class,'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class,'store']);
    Route::get('forgot-password', [PasswordResetLinkController::class,'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class,'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class,'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class,'store'])->name('password.store');
});
Route::post('logout', [AuthenticatedSessionController::class,'destroy'])->name('logout')->middleware('auth');

// ---- Agency (Owner + Employee) ----
Route::middleware(['auth','App\Http\Middleware\SetAgencyTeam','App\Http\Middleware\EnsureAgencySubscription'])
    ->group(function() {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    // CRM - Clients
    Route::resource('clients', ClientController::class);
    Route::patch('clients/{client}/stage', [ClientController::class,'updateStage'])->name('clients.stage');
    Route::post('clients/{client}/notes', [ClientController::class,'addNote'])->name('clients.notes');

    // Projects
    Route::resource('projects', ProjectController::class);

    // Tasks
    Route::get('tasks', [TaskController::class,'index'])->name('tasks.index');
    Route::post('tasks', [TaskController::class,'store'])->name('tasks.store');
    Route::get('tasks/{task}', [TaskController::class,'show'])->name('tasks.show');
    Route::patch('tasks/{task}', [TaskController::class,'update'])->name('tasks.update');
    Route::delete('tasks/{task}', [TaskController::class,'destroy'])->name('tasks.destroy');
    Route::post('tasks/{task}/move', [TaskController::class,'moveColumn'])->name('tasks.move');
    Route::post('tasks/{task}/comments', [TaskController::class,'addComment'])->name('tasks.comments');
    Route::post('tasks/{task}/attachments', [TaskController::class,'uploadAttachment'])->name('tasks.attachments');

    // Time Entries
    Route::get('time', [TimeEntryController::class,'index'])->name('time.index');
    Route::post('time', [TimeEntryController::class,'store'])->name('time.store');
    Route::post('time/start', [TimeEntryController::class,'startTimer'])->name('time.start');
    Route::post('time/stop', [TimeEntryController::class,'stopTimer'])->name('time.stop');
    Route::delete('time/{entry}', [TimeEntryController::class,'destroy'])->name('time.destroy');

    // Invoices
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/send', [InvoiceController::class,'send'])->name('invoices.send');
    Route::post('invoices/{invoice}/payment', [InvoiceController::class,'recordPayment'])->name('invoices.payment');
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class,'downloadPdf'])->name('invoices.pdf');

    // Meetings
    Route::resource('meetings', MeetingController::class);
    Route::post('meetings/{meeting}/summarize', [MeetingController::class,'summarize'])->name('meetings.summarize');

    // Files
    Route::get('files', [FileController::class,'index'])->name('files.index');
    Route::post('files/upload', [FileController::class,'upload'])->name('files.upload');
    Route::get('files/{file}/download', [FileController::class,'download'])->name('files.download');
    Route::delete('files/{file}', [FileController::class,'destroy'])->name('files.destroy');
    Route::post('files/folder', [FileController::class,'createFolder'])->name('files.folder');

    // AI Assistant
    Route::get('ai', [AiController::class,'index'])->name('ai.index');
    Route::post('ai/chat', [AiController::class,'chat'])->name('ai.chat');
    Route::post('ai/projects/{project}/summarize', [AiController::class,'summarizeProject'])->name('ai.project.summarize');
    Route::post('ai/tasks/generate', [AiController::class,'generateTasks'])->name('ai.tasks.generate');
    Route::post('ai/quote', [AiController::class,'writeQuote'])->name('ai.quote');
    Route::post('ai/email', [AiController::class,'writeEmail'])->name('ai.email');
    Route::post('ai/contract', [AiController::class,'writeContract'])->name('ai.contract');
    Route::post('ai/content', [AiController::class,'generateContent'])->name('ai.content');

    // Team
    Route::get('team', [TeamController::class,'index'])->name('team.index');
    Route::get('team/invite', [TeamController::class,'create'])->name('team.create');
    Route::post('team', [TeamController::class,'store'])->name('team.store');
    Route::patch('team/{user}', [TeamController::class,'update'])->name('team.update');
    Route::delete('team/{user}', [TeamController::class,'destroy'])->name('team.destroy');

    // Notifications
    Route::get('notifications', fn() => \Inertia\Inertia::render('Notifications/Index',['notifications'=>auth()->user()->notifications()->paginate(20)]))->name('notifications.index');
    Route::post('notifications/{id}/read', fn($id) => tap(auth()->user()->notifications()->find($id),fn($n)=>$n?->markAsRead()) && back())->name('notifications.read');
    Route::post('notifications/read-all', fn() => auth()->user()->unreadNotifications->markAsRead() && back())->name('notifications.read-all');
});

// ---- Admin ----
Route::middleware(['auth','App\Http\Middleware\SetAgencyTeam','role:super-admin'])->prefix('admin')->name('admin.')->group(function() {
    Route::get('/dashboard', [AdminDashboardController::class,'index'])->name('dashboard');
    Route::get('/agencies', [AdminDashboardController::class,'agencies'])->name('agencies');
    Route::get('/plans', [AdminDashboardController::class,'plans'])->name('plans');
    Route::patch('/plans/{plan}', [AdminDashboardController::class,'updatePlan'])->name('plans.update');
    Route::patch('/agencies/{agency}/status', [AdminDashboardController::class,'suspendAgency'])->name('agencies.status');
});

// ---- Client Portal ----
Route::middleware(['auth','App\Http\Middleware\SetAgencyTeam','role:client'])->prefix('client')->name('client.')->group(function() {
    Route::get('/dashboard', [ClientDashboardController::class,'index'])->name('dashboard');
    Route::get('/projects', [ClientDashboardController::class,'projects'])->name('projects');
    Route::get('/invoices', [ClientDashboardController::class,'invoices'])->name('invoices');
    Route::get('/files', [ClientDashboardController::class,'files'])->name('files');
    Route::post('/tasks/{task}/approve', [ClientDashboardController::class,'approveTask'])->name('tasks.approve');
});

// ---- Billing ----
Route::middleware('auth')->group(function() {
    Route::get('/billing/suspended', fn()=>\Inertia\Inertia::render('Billing/Suspended'))->name('billing.suspended');
    Route::get('/billing/trial-expired', fn()=>\Inertia\Inertia::render('Billing/TrialExpired'))->name('billing.trial-expired');
    Route::get('/billing/cancelled', fn()=>\Inertia\Inertia::render('Billing/Cancelled'))->name('billing.cancelled');
    Route::get('/billing/success', fn()=>\Inertia\Inertia::render('Billing/Success'))->name('billing.success');
    Route::get('/billing/cancel', fn()=>\Inertia\Inertia::render('Billing/Cancel'))->name('billing.cancel');
});

Route::get('/', fn() => \Inertia\Inertia::render('Welcome'))->name('home');

// ---- Reports ----
Route::middleware(['auth','App\Http\Middleware\SetAgencyTeam'])->group(function() {
    Route::get('reports', [App\Http\Controllers\Agency\ReportsController::class,'index'])->name('reports.index');
    Route::get('reports/export', [App\Http\Controllers\Agency\ReportsController::class,'export'])->name('reports.export');

    // Chat / Messaging
    Route::get('chat', [App\Http\Controllers\Agency\ChatController::class,'index'])->name('chat.index');
    Route::post('chat/conversations', [App\Http\Controllers\Agency\ChatController::class,'createConversation'])->name('chat.conversations');
    Route::get('chat/{conversation}/messages', [App\Http\Controllers\Agency\ChatController::class,'messages'])->name('chat.messages');
    Route::post('chat/{conversation}/messages', [App\Http\Controllers\Agency\ChatController::class,'sendMessage'])->name('chat.send');

    // Support Tickets
    Route::get('support', [App\Http\Controllers\Agency\SupportController::class,'index'])->name('support.index');
    Route::post('support', [App\Http\Controllers\Agency\SupportController::class,'store'])->name('support.store');
    Route::get('support/{ticket}', [App\Http\Controllers\Agency\SupportController::class,'show'])->name('support.show');
    Route::patch('support/{ticket}', [App\Http\Controllers\Agency\SupportController::class,'update'])->name('support.update');
    Route::post('support/{ticket}/reply', [App\Http\Controllers\Agency\SupportController::class,'reply'])->name('support.reply');

    // Audit Log
    Route::get('audit', [App\Http\Controllers\Agency\AuditController::class,'index'])->name('audit.index');
    Route::get('audit/export', [App\Http\Controllers\Agency\AuditController::class,'export'])->name('audit.export');

    // Admin Plans
    Route::post('admin/plans', [App\Http\Controllers\Admin\DashboardController::class,'storePlan'])->name('admin.plans.store');
});

// Public pages
Route::get('/about', fn() => \Inertia\Inertia::render('Public/About'))->name('about');
Route::get('/privacy', fn() => \Inertia\Inertia::render('Public/Privacy'))->name('privacy');
Route::get('/terms', fn() => \Inertia\Inertia::render('Public/Terms'))->name('terms');
