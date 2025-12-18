<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use App\Models\AuditFinding;
use Illuminate\Http\Request;

class AuditFindingController extends Controller
{
    public function store(Request $request, Audit $audit)
    {
        $validated = $request->validate([
            'finding_type' => 'required|in:data_review,language_editing,procedural',
            'finding_category' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'nullable|in:not_mentioned,not_updated,not_added,not_clarified,not_available,recommendation,approved',
            'correction_suggestion' => 'nullable|string',
        ]);

        $audit->auditFindings()->create($validated);

        return redirect()->route('audits.show', $audit)
            ->with('success', 'تم إضافة ملاحظة التدقيق بنجاح');
    }

    public function update(Request $request, Audit $audit, AuditFinding $auditFinding)
    {
        $validated = $request->validate([
            'finding_type' => 'required|in:data_review,language_editing,procedural',
            'finding_category' => 'nullable|string|max:255',
            'description' => 'required|string',
            'status' => 'nullable|in:not_mentioned,not_updated,not_added,not_clarified,not_available,recommendation,approved',
            'correction_suggestion' => 'nullable|string',
        ]);

        $auditFinding->update($validated);

        return redirect()->route('audits.show', $audit)
            ->with('success', 'تم تحديث ملاحظة التدقيق بنجاح');
    }

    public function destroy(Audit $audit, AuditFinding $auditFinding)
    {
        $auditFinding->delete();

        return redirect()->route('audits.show', $audit)
            ->with('success', 'تم حذف ملاحظة التدقيق بنجاح');
    }
}
