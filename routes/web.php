<?php
use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuditItemController;
use App\Http\Controllers\AuditFindingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');
Route::resource('audits', AuditController::class);
Route::post('audits/{audit}/items', [AuditItemController::class, 'store'])->name('audits.items.store');
Route::put('audits/{audit}/items/{auditItem}', [AuditItemController::class, 'update'])->name('audits.items.update');
Route::delete('audits/{audit}/items/{auditItem}', [AuditItemController::class, 'destroy'])->name('audits.items.destroy');
Route::post('audits/{audit}/findings', [AuditFindingController::class, 'store'])->name('audits.findings.store');
Route::put('audits/{audit}/findings/{auditFinding}', [AuditFindingController::class, 'update'])->name('audits.findings.update');
Route::delete('audits/{audit}/findings/{auditFinding}', [AuditFindingController::class, 'destroy'])->name('audits.findings.destroy');
Route::get('audits/{audit}/report', [AuditController::class, 'report'])->name('audits.report');



