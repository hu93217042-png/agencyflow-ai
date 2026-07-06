<?php
use App\Http\Controllers\Api\V1\{ProjectApiController,TaskApiController,ClientApiController,InvoiceApiController,AiApiController,ReportsApiController};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum','App\Http\Middleware\SetAgencyTeam'])->prefix('v1')->name('api.v1.')->group(function() {
    Route::get('/user', fn(Request $r)=>$r->user()->load('agency','roles'))->name('user');
    Route::apiResource('projects', ProjectApiController::class);
    Route::apiResource('tasks', TaskApiController::class);
    Route::apiResource('clients', ClientApiController::class);
    Route::apiResource('invoices', InvoiceApiController::class)->only(['index','show']);
    Route::get('invoices/{invoice}/pdf', [InvoiceApiController::class,'generatePdf'])->name('invoices.pdf');
    Route::post('ai/chat', [AiApiController::class,'chat'])->middleware('throttle:ai')->name('ai.chat');
    Route::post('ai/generate-tasks', [AiApiController::class,'generateTasks'])->name('ai.tasks');
    Route::post('ai/generate-content', [AiApiController::class,'generateContent'])->name('ai.content');
    Route::get('reports/revenue', [ReportsApiController::class,'revenue'])->name('reports.revenue');
    Route::get('reports/projects', [ReportsApiController::class,'projectPerformance'])->name('reports.projects');
    Route::get('reports/team', [ReportsApiController::class,'teamProductivity'])->name('reports.team');
    Route::get('reports/clients', [ReportsApiController::class,'clientProfitability'])->name('reports.clients');
    // Sanctum token
    Route::post('/tokens/create', function(Request $r) {
        $r->validate(['token_name'=>'required']);
        return ['token'=>$r->user()->createToken($r->token_name)->plainTextToken];
    })->name('tokens.create');
    Route::delete('/tokens/revoke', function(Request $r) {
        $r->user()->tokens()->delete();
        return response()->noContent();
    })->name('tokens.revoke');
});
