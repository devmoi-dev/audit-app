@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold">تفاصيل التدقيق</h2>
        <div class="space-x-2">
            <a href="{{ route('audits.report', $audit) }}" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">التقرير النهائي</a>
            <a href="{{ route('audits.edit', $audit) }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">تعديل</a>
            <a href="{{ route('audits.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">رجوع</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">رقم التدقيق</h3>
                    <p class="mt-1 text-lg">{{ $audit->audit_number }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">القسم</h3>
                    <p class="mt-1 text-lg">{{ $audit->department }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">اسم المدقق</h3>
                    <p class="mt-1 text-lg">{{ $audit->auditor_name }}</p>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">تاريخ التدقيق</h3>
                    <p class="mt-1 text-lg">{{ $audit->audit_date->format('Y-m-d') }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">نوع التدقيق</h3>
                    <p class="mt-1 text-lg font-bold text-blue-600">{{ $audit->audit_type_name }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 uppercase">الحالة</h3>
                    <span class="mt-1 inline-flex px-3 py-1 text-sm font-semibold rounded-full
                        @if($audit->status === 'completed') bg-green-100 text-green-800
                        @elseif($audit->status === 'in_progress') bg-yellow-100 text-yellow-800
                        @elseif($audit->status === 'closed') bg-gray-100 text-gray-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $audit->status)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Data & Information Review Section --}}
    @if($audit->audit_type === 'data_and_information')
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <div class="bg-blue-600 text-white px-6 py-3">
                <h3 class="text-xl font-bold">مراجعة البيانات والمعلومات</h3>
            </div>
            <div class="p-6">
                <form action="{{ route('audits.items.store', $audit) }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                    @csrf
                    <h4 class="font-bold mb-4">إضافة عنصر للمراجعة</h4>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">نوع البيانات *</label>
                            <select name="item_type" class="w-full px-3 py-2 border rounded-lg" required>
                                <option value="">اختر نوع البيانات</option>
                                @foreach($itemTypes as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">القيمة *</label>
                            <input type="text" name="item_value" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">هل البيانات صحيحة؟ *</label>
                        <div class="flex gap-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="is_correct" value="1" class="mr-2" required>
                                <span>نعم</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="is_correct" value="0" class="mr-2" required>
                                <span>لا</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">ملاحظات المدقق</label>
                        <textarea name="auditor_notes" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">توصية التصحيح</label>
                        <textarea name="correction_recommendation" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">إضافة عنصر</button>
                </form>

                @if($audit->auditItems->count() > 0)
                    <h4 class="font-bold mb-4">العناصر المدققة</h4>
                    <div class="space-y-4">
                        @foreach($audit->auditItems as $item)
                            <div class="border rounded-lg p-4 {{ $item->is_correct ? 'bg-green-50' : 'bg-red-50' }}">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="font-bold">{{ $item->item_type_name }}:</span>
                                        <span>{{ $item->item_value }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-1 text-sm rounded {{ $item->is_correct ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                            {{ $item->is_correct ? 'صحيح' : 'خطأ' }}
                                        </span>
                                        <form action="{{ route('audits.items.destroy', [$audit, $item]) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                                        </form>
                                    </div>
                                </div>
                                @if($item->auditor_notes)
                                    <p class="text-sm text-gray-700 mt-2"><strong>ملاحظات:</strong> {{ $item->auditor_notes }}</p>
                                @endif
                                @if($item->correction_recommendation)
                                    <p class="text-sm text-gray-700 mt-1"><strong>توصية:</strong> {{ $item->correction_recommendation }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">لم يتم إضافة عناصر للمراجعة بعد</p>
                @endif
            </div>
        </div>
    @endif

    {{-- Language & Editing Audit Section --}}
    @if($audit->audit_type === 'language_and_edit')
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <div class="bg-green-600 text-white px-6 py-3">
                <h3 class="text-xl font-bold">تدقيق اللغة والتحرير</h3>
            </div>
            <div class="p-6">
                <form action="{{ route('audits.findings.store', $audit) }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                    @csrf
                    <input type="hidden" name="finding_type" value="language_editing">

                    <h4 class="font-bold mb-4">إضافة ملاحظة تدقيق</h4>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">الفئة *</label>
                            <select name="finding_category" class="w-full px-3 py-2 border rounded-lg" required>
                                <option value="">اختر الفئة</option>
                                @foreach($languageCategories as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">الحالة</label>
                            <select name="status" class="w-full px-3 py-2 border rounded-lg">
                                <option value="">اختر الحالة</option>
                                @foreach($findingStatuses as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">الوصف *</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">اقتراح التصحيح</label>
                        <textarea name="correction_suggestion" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">إضافة ملاحظة</button>
                </form>

                @if($audit->auditFindings->where('finding_type', 'language_editing')->count() > 0)
                    <h4 class="font-bold mb-4">ملاحظات التدقيق اللغوي</h4>
                    <div class="space-y-4">
                        @foreach($audit->auditFindings->where('finding_type', 'language_editing') as $finding)
                            <div class="border rounded-lg p-4 bg-yellow-50">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="px-2 py-1 text-sm rounded bg-blue-200 text-blue-800">{{ $finding->category_name }}</span>
                                        @if($finding->status)
                                            <span class="px-2 py-1 text-sm rounded bg-gray-200 text-gray-800">{{ $finding->status_name }}</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('audits.findings.destroy', [$audit, $finding]) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                                    </form>
                                </div>
                                <p class="text-gray-700 mt-2">{{ $finding->description }}</p>
                                @if($finding->correction_suggestion)
                                    <p class="text-sm text-green-700 mt-2"><strong>الاقتراح:</strong> {{ $finding->correction_suggestion }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">لم يتم إضافة ملاحظات تدقيق بعد</p>
                @endif
            </div>
        </div>
    @endif

    {{-- Procedural Audit Section --}}
    @if($audit->audit_type === 'procedure')
        <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
            <div class="bg-purple-600 text-white px-6 py-3">
                <h3 class="text-xl font-bold">تدقيق الإجراءات</h3>
            </div>
            <div class="p-6">
                <form action="{{ route('audits.findings.store', $audit) }}" method="POST" class="mb-6 bg-gray-50 p-4 rounded">
                    @csrf
                    <input type="hidden" name="finding_type" value="procedural">

                    <h4 class="font-bold mb-4">إضافة نتيجة تدقيق</h4>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">فئة الإجراء *</label>
                            <select name="finding_category" class="w-full px-3 py-2 border rounded-lg" required>
                                <option value="">اختر فئة الإجراء</option>
                                @foreach($proceduralCategories as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">الحالة *</label>
                            <select name="status" class="w-full px-3 py-2 border rounded-lg" required>
                                <option value="">اختر الحالة</option>
                                @foreach($findingStatuses as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">الوصف *</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-lg" required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">التوصية</label>
                        <textarea name="correction_suggestion" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
                    </div>

                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">إضافة نتيجة</button>
                </form>

                @if($audit->auditFindings->where('finding_type', 'procedural')->count() > 0)
                    <h4 class="font-bold mb-4">نتائج تدقيق الإجراءات</h4>
                    <div class="space-y-4">
                        @foreach($audit->auditFindings->where('finding_type', 'procedural') as $finding)
                            <div class="border rounded-lg p-4 bg-purple-50">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="px-2 py-1 text-sm rounded bg-purple-200 text-purple-800">{{ $finding->category_name }}</span>
                                        @if($finding->status)
                                            <span class="px-2 py-1 text-sm rounded
                                                @if($finding->status === 'approved') bg-green-200 text-green-800
                                                @elseif($finding->status === 'recommendation') bg-blue-200 text-blue-800
                                                @else bg-red-200 text-red-800
                                                @endif">
                                                {{ $finding->status_name }}
                                            </span>
                                        @endif
                                    </div>
                                    <form action="{{ route('audits.findings.destroy', [$audit, $finding]) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                                    </form>
                                </div>
                                <p class="text-gray-700 mt-2">{{ $finding->description }}</p>
                                @if($finding->correction_suggestion)
                                    <p class="text-sm text-purple-700 mt-2"><strong>التوصية:</strong> {{ $finding->correction_suggestion }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">لم يتم إضافة نتائج تدقيق بعد</p>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
