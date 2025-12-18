@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6 no-print">
        <h2 class="text-3xl font-bold">التقرير النهائي للتدقيق</h2>
        <div class="space-x-2">
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">طباعة التقرير</button>
            <a href="{{ route('audits.show', $audit) }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">رجوع</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        {{-- Report Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-6">
            <h1 class="text-3xl font-bold text-center mb-2">تقرير التدقيق الشامل</h1>
            <p class="text-center text-lg">{{ $audit->audit_type_name }}</p>
        </div>

        {{-- Audit Information --}}
        <div class="p-8 border-b-2">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">معلومات التدقيق الأساسية</h2>
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-sm text-gray-600 mb-1">رقم التدقيق</p>
                    <p class="text-lg font-bold">{{ $audit->audit_number }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-sm text-gray-600 mb-1">القسم</p>
                    <p class="text-lg font-bold">{{ $audit->department }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-sm text-gray-600 mb-1">اسم المدقق</p>
                    <p class="text-lg font-bold">{{ $audit->auditor_name }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-sm text-gray-600 mb-1">تاريخ التدقيق</p>
                    <p class="text-lg font-bold">{{ $audit->audit_date->format('Y-m-d') }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-sm text-gray-600 mb-1">نوع التدقيق</p>
                    <p class="text-lg font-bold text-blue-600">{{ $audit->audit_type_name }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-sm text-gray-600 mb-1">الحالة</p>
                    <p class="text-lg font-bold {{ $audit->status === 'completed' ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ ucfirst(str_replace('_', ' ', $audit->status)) }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Data & Information Review Results --}}
        @if($audit->audit_type === 'data_and_information' && $audit->auditItems->count() > 0)
            <div class="p-8 border-b-2">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
                    <span class="w-2 h-8 bg-blue-600 inline-block mr-3"></span>
                    نتائج مراجعة البيانات والمعلومات
                </h2>

                <div class="mb-6 grid grid-cols-3 gap-4">
                    <div class="bg-green-50 border-l-4 border-green-500 p-4">
                        <p class="text-2xl font-bold text-green-700">{{ $audit->auditItems->where('is_correct', true)->count() }}</p>
                        <p class="text-sm text-gray-600">عناصر صحيحة</p>
                    </div>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4">
                        <p class="text-2xl font-bold text-red-700">{{ $audit->auditItems->where('is_correct', false)->count() }}</p>
                        <p class="text-sm text-gray-600">عناصر تحتاج تصحيح</p>
                    </div>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                        <p class="text-2xl font-bold text-blue-700">{{ $audit->auditItems->count() }}</p>
                        <p class="text-sm text-gray-600">إجمالي العناصر المراجعة</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach($audit->auditItems as $item)
                        <div class="border-l-4 p-4 {{ $item->is_correct ? 'bg-green-50 border-green-500' : 'bg-red-50 border-red-500' }}">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <span class="font-bold text-gray-700">{{ $item->item_type_name }}:</span>
                                    <span class="text-gray-900">{{ $item->item_value }}</span>
                                </div>
                                <span class="px-3 py-1 text-sm font-bold rounded {{ $item->is_correct ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                    {{ $item->is_correct ? '✓ صحيح' : '✗ خطأ' }}
                                </span>
                            </div>
                            @if($item->auditor_notes)
                                <p class="text-sm text-gray-700 mt-2 bg-white p-2 rounded">
                                    <strong>ملاحظات المدقق:</strong> {{ $item->auditor_notes }}
                                </p>
                            @endif
                            @if($item->correction_recommendation)
                                <p class="text-sm text-blue-700 mt-2 bg-blue-100 p-2 rounded">
                                    <strong>📝 توصية التصحيح:</strong> {{ $item->correction_recommendation }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Language & Editing Audit Results --}}
        @if($audit->audit_type === 'language_and_edit' && $audit->auditFindings->where('finding_type', 'language_editing')->count() > 0)
            <div class="p-8 border-b-2">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
                    <span class="w-2 h-8 bg-green-600 inline-block mr-3"></span>
                    نتائج تدقيق اللغة والتحرير
                </h2>

                @php
                    $languageFindings = $audit->auditFindings->where('finding_type', 'language_editing');
                    $groupedByCategory = $languageFindings->groupBy('finding_category');
                @endphp

                <div class="mb-6 grid grid-cols-3 gap-4">
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                        <p class="text-2xl font-bold text-yellow-700">{{ $groupedByCategory->get('text_formatting', collect())->count() }}</p>
                        <p class="text-sm text-gray-600">مشاكل التنسيق</p>
                    </div>
                    <div class="bg-orange-50 border-l-4 border-orange-500 p-4">
                        <p class="text-2xl font-bold text-orange-700">{{ $groupedByCategory->get('font_size', collect())->count() }}</p>
                        <p class="text-sm text-gray-600">مشاكل حجم الخط</p>
                    </div>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4">
                        <p class="text-2xl font-bold text-red-700">{{ $groupedByCategory->get('spelling', collect())->count() }}</p>
                        <p class="text-sm text-gray-600">أخطاء إملائية</p>
                    </div>
                </div>

                @foreach($groupedByCategory as $category => $findings)
                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-3 text-gray-700 bg-gray-100 p-3 rounded">
                            {{ \App\Models\AuditFinding::LANGUAGE_CATEGORIES[$category] ?? $category }}
                            <span class="text-sm font-normal text-gray-600">({{ $findings->count() }} ملاحظة)</span>
                        </h3>
                        <div class="space-y-2">
                            @foreach($findings as $finding)
                                <div class="bg-yellow-50 border-r-4 border-yellow-400 p-3">
                                    <div class="flex justify-between items-start mb-1">
                                        <p class="text-gray-900">{{ $finding->description }}</p>
                                        @if($finding->status)
                                            <span class="px-2 py-1 text-xs rounded bg-gray-200 text-gray-700">
                                                {{ $finding->status_name }}
                                            </span>
                                        @endif
                                    </div>
                                    @if($finding->correction_suggestion)
                                        <p class="text-sm text-green-700 mt-2 bg-green-100 p-2 rounded">
                                            <strong>✏️ اقتراح التصحيح:</strong> {{ $finding->correction_suggestion }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Procedural Audit Results --}}
        @if($audit->audit_type === 'procedure' && $audit->auditFindings->where('finding_type', 'procedural')->count() > 0)
            <div class="p-8 border-b-2">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 flex items-center">
                    <span class="w-2 h-8 bg-purple-600 inline-block mr-3"></span>
                    نتائج تدقيق الإجراءات
                </h2>

                @php
                    $proceduralFindings = $audit->auditFindings->where('finding_type', 'procedural');
                    $groupedByCategory = $proceduralFindings->groupBy('finding_category');
                    $groupedByStatus = $proceduralFindings->groupBy('status');
                @endphp

                <div class="mb-6 grid grid-cols-4 gap-4">
                    <div class="bg-green-50 border-l-4 border-green-500 p-4">
                        <p class="text-2xl font-bold text-green-700">{{ $groupedByStatus->get('approved', collect())->count() }}</p>
                        <p class="text-sm text-gray-600">معتمد</p>
                    </div>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                        <p class="text-2xl font-bold text-blue-700">{{ $groupedByStatus->get('recommendation', collect())->count() }}</p>
                        <p class="text-sm text-gray-600">توصية</p>
                    </div>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4">
                        <p class="text-2xl font-bold text-red-700">
                            {{ $groupedByStatus->get('not_mentioned', collect())->count() +
                               $groupedByStatus->get('not_updated', collect())->count() +
                               $groupedByStatus->get('not_added', collect())->count() +
                               $groupedByStatus->get('not_clarified', collect())->count() +
                               $groupedByStatus->get('not_available', collect())->count() }}
                        </p>
                        <p class="text-sm text-gray-600">يحتاج تحسين</p>
                    </div>
                    <div class="bg-purple-50 border-l-4 border-purple-500 p-4">
                        <p class="text-2xl font-bold text-purple-700">{{ $proceduralFindings->count() }}</p>
                        <p class="text-sm text-gray-600">إجمالي النتائج</p>
                    </div>
                </div>

                @foreach($groupedByCategory as $category => $findings)
                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-3 text-gray-700 bg-purple-100 p-3 rounded">
                            {{ \App\Models\AuditFinding::PROCEDURAL_CATEGORIES[$category] ?? $category }}
                            <span class="text-sm font-normal text-gray-600">({{ $findings->count() }} نتيجة)</span>
                        </h3>
                        <div class="space-y-2">
                            @foreach($findings as $finding)
                                <div class="border-r-4 p-3
                                    @if($finding->status === 'approved') bg-green-50 border-green-500
                                    @elseif($finding->status === 'recommendation') bg-blue-50 border-blue-500
                                    @else bg-red-50 border-red-500
                                    @endif">
                                    <div class="flex justify-between items-start mb-1">
                                        <p class="text-gray-900 flex-1">{{ $finding->description }}</p>
                                        @if($finding->status)
                                            <span class="px-3 py-1 text-sm font-bold rounded ml-2
                                                @if($finding->status === 'approved') bg-green-200 text-green-800
                                                @elseif($finding->status === 'recommendation') bg-blue-200 text-blue-800
                                                @else bg-red-200 text-red-800
                                                @endif">
                                                {{ $finding->status_name }}
                                            </span>
                                        @endif
                                    </div>
                                    @if($finding->correction_suggestion)
                                        <p class="text-sm text-purple-700 mt-2 bg-purple-100 p-2 rounded">
                                            <strong>💡 التوصية:</strong> {{ $finding->correction_suggestion }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Summary and Recommendations --}}
        <div class="p-8 bg-gray-50">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">الملخص والتوصيات العامة</h2>

            @if($audit->findings)
                <div class="mb-4 bg-white p-4 rounded border-l-4 border-blue-500">
                    <h3 class="font-bold text-gray-700 mb-2">النتائج العامة:</h3>
                    <p class="text-gray-900 whitespace-pre-line">{{ $audit->findings }}</p>
                </div>
            @endif

            @if($audit->recommendations)
                <div class="bg-white p-4 rounded border-l-4 border-green-500">
                    <h3 class="font-bold text-gray-700 mb-2">التوصيات العامة:</h3>
                    <p class="text-gray-900 whitespace-pre-line">{{ $audit->recommendations }}</p>
                </div>
            @endif

            @if($audit->severity)
                <div class="mt-4 bg-white p-4 rounded">
                    <span class="font-bold text-gray-700">مستوى الخطورة: </span>
                    <span class="px-3 py-1 rounded font-bold
                        @if($audit->severity === 'Critical') bg-red-200 text-red-800
                        @elseif($audit->severity === 'High') bg-orange-200 text-orange-800
                        @elseif($audit->severity === 'Medium') bg-yellow-200 text-yellow-800
                        @else bg-green-200 text-green-800
                        @endif">
                        {{ $audit->severity }}
                    </span>
                </div>
            @endif

            @if($audit->follow_up_date)
                <div class="mt-4 bg-white p-4 rounded">
                    <span class="font-bold text-gray-700">تاريخ المتابعة المقرر: </span>
                    <span class="text-blue-600 font-bold">{{ $audit->follow_up_date->format('Y-m-d') }}</span>
                </div>
            @endif
        </div>

        {{-- Report Footer --}}
        <div class="p-6 bg-gray-800 text-white text-center">
            <p class="text-sm">تم إنشاء التقرير بتاريخ: {{ now()->format('Y-m-d H:i:s') }}</p>
            <p class="text-xs mt-2 text-gray-400">نظام التدقيق اليدوي للبيانات</p>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print {
            display: none !important;
        }
        body {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
@endsection
