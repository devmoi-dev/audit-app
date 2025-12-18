<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Models\AuditItem;
use Illuminate\Http\Request;

class AuditItemController extends Controller
{
    public function store(Request $request, Audit $audit)
    {
        $validated = $request->validate([
            'item_type' => 'required|in:case_number,email,phone,url,establishment_number,account_name',
            'item_value' => 'required|string|max:255',
            'is_correct' => 'required|boolean',
            'auditor_notes' => 'nullable|string',
            'correction_recommendation' => 'nullable|string',
        ]);

        $audit->auditItems()->create($validated);

        return redirect()->route('audits.show', $audit)
            ->with('success', 'تم إضافة عنصر المراجعة بنجاح');
    }

    public function update(Request $request, Audit $audit, AuditItem $auditItem)
    {
        $validated = $request->validate([
            'item_type' => 'required|in:case_number,email,phone,url,establishment_number,account_name',
            'item_value' => 'required|string|max:255',
            'is_correct' => 'required|boolean',
            'auditor_notes' => 'nullable|string',
            'correction_recommendation' => 'nullable|string',
        ]);

        $auditItem->update($validated);

        return redirect()->route('audits.show', $audit)
            ->with('success', 'تم تحديث عنصر المراجعة بنجاح');
    }

    public function destroy(Audit $audit, AuditItem $auditItem)
    {
        $auditItem->delete();

        return redirect()->route('audits.show', $audit)
            ->with('success', 'تم حذف عنصر المراجعة بنجاح');
    }
}
