<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $audits = Audit::latest()->paginate(10);
        return view('audits.index', compact('audits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $auditTypes = Audit::getAuditTypes();
        return view('audits.create', compact('auditTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'audit_number' => 'required|unique:audits|max:255',
            'department' => 'required|max:255',
            'auditor_name' => 'required|max:255',
            'audit_date' => 'required|date',
            'audit_type' => 'required|in:language_and_edit,procedure,data_and_information',
            'findings' => 'required',
            'recommendations' => 'nullable',
            'status' => 'required|in:pending,in_progress,completed,closed',
            'severity' => 'nullable|max:255',
            'follow_up_date' => 'nullable|date',
        ]);

        Audit::create($validated);

        return redirect()->route('audits.index')
            ->with('success', 'Audit record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Audit $audit)
    {
        $audit->load(['auditItems', 'auditFindings', 'languageEntries', 'procedureEntries']);

        // Data & Information types
        $itemTypes = \App\Models\AuditItem::getItemTypes();

        // Language Audit data
        $languageCategories = \App\Models\LanguageAuditEntry::getCategories();
        $languageStatuses = \App\Models\LanguageAuditEntry::getStatuses();

        // Procedure Audit data
        $procedureCategories = \App\Models\ProcedureAuditEntry::getCategories();
        $procedureStatuses = \App\Models\ProcedureAuditEntry::getStatuses();

        // Legacy data (for backward compatibility)
        $findingStatuses = \App\Models\AuditFinding::getStatuses();
        $proceduralCategories = \App\Models\AuditFinding::getProceduralCategories();

        return view('audits.show', compact(
            'audit',
            'itemTypes',
            'languageCategories',
            'languageStatuses',
            'procedureCategories',
            'procedureStatuses',
            'findingStatuses',
            'proceduralCategories'
        ));
    }

    public function report(Audit $audit)
    {
        $audit->load(['auditItems', 'auditFindings']);
        return view('audits.report', compact('audit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Audit $audit)
    {
        $auditTypes = Audit::getAuditTypes();
        return view('audits.edit', compact('audit', 'auditTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Audit $audit)
    {
        $validated = $request->validate([
            'audit_number' => 'required|max:255|unique:audits,audit_number,' . $audit->id,
            'department' => 'required|max:255',
            'auditor_name' => 'required|max:255',
            'audit_date' => 'required|date',
            'audit_type' => 'required|in:language_and_edit,procedure,data_and_information',
            'findings' => 'required',
            'recommendations' => 'nullable',
            'status' => 'required|in:pending,in_progress,completed,closed',
            'severity' => 'nullable|max:255',
            'follow_up_date' => 'nullable|date',
        ]);

        $audit->update($validated);

        return redirect()->route('audits.index')
            ->with('success', 'Audit record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Audit $audit)
    {
        $audit->delete();

        return redirect()->route('audits.index')
            ->with('success', 'Audit record deleted successfully.');
    }
}
