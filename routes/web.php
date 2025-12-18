<?php
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuditItemController;
use App\Http\Controllers\AuditFindingController;
use App\Http\Controllers\LanguageAuditEntryController;
use App\Http\Controllers\ProcedureAuditEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('audits', AuditController::class);
Route::get('audits/{audit}/report', [AuditController::class, 'report'])->name('audits.report');

// Data & Information Audit Routes (Audit Items)
Route::post('audits/{audit}/items', [AuditItemController::class, 'store'])->name('audits.items.store');
Route::put('audits/{audit}/items/{auditItem}', [AuditItemController::class, 'update'])->name('audits.items.update');
Route::delete('audits/{audit}/items/{auditItem}', [AuditItemController::class, 'destroy'])->name('audits.items.destroy');

// Language & Edit Audit Routes (Language Entries)
Route::post('audits/{audit}/language-entries', [LanguageAuditEntryController::class, 'store'])->name('audits.language.store');
Route::put('audits/{audit}/language-entries/{languageEntry}', [LanguageAuditEntryController::class, 'update'])->name('audits.language.update');
Route::delete('audits/{audit}/language-entries/{languageEntry}', [LanguageAuditEntryController::class, 'destroy'])->name('audits.language.destroy');

// Procedure Audit Routes (Procedure Entries)
Route::post('audits/{audit}/procedure-entries', [ProcedureAuditEntryController::class, 'store'])->name('audits.procedure.store');
Route::put('audits/{audit}/procedure-entries/{procedureEntry}', [ProcedureAuditEntryController::class, 'update'])->name('audits.procedure.update');
Route::delete('audits/{audit}/procedure-entries/{procedureEntry}', [ProcedureAuditEntryController::class, 'destroy'])->name('audits.procedure.destroy');

// Legacy Findings Routes (kept for backward compatibility)
Route::post('audits/{audit}/findings', [AuditFindingController::class, 'store'])->name('audits.findings.store');
Route::put('audits/{audit}/findings/{auditFinding}', [AuditFindingController::class, 'update'])->name('audits.findings.update');
Route::delete('audits/{audit}/findings/{auditFinding}', [AuditFindingController::class, 'destroy'])->name('audits.findings.destroy');



