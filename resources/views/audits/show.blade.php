@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Page Header --}}
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">تفاصيل التدقيق #{{ $audit->audit_number }}</h1>
                <p class="text-gray-600">عرض وإدارة بيانات التدقيق والملاحظات</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('audits.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    <svg class="h-5 w-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    رجوع
                </a>
                <a href="{{ route('audits.edit', $audit) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <svg class="h-5 w-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    تعديل
                </a>
                <a href="{{ route('audits.report', $audit) }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
                    <svg class="h-5 w-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    التقرير النهائي
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-r-4 border-green-500 p-4 rounded-lg">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-green-500 ml-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-green-800 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Audit Information Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">معلومات التدقيق</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500">القسم</p>
                    <p class="text-base font-semibold text-gray-900">{{ $audit->department }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500">اسم المدقق</p>
                    <p class="text-base font-semibold text-gray-900">{{ $audit->auditor_name }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500">تاريخ التدقيق</p>
                    <p class="text-base font-semibold text-gray-900">{{ $audit->audit_date->format('Y-m-d') }}</p>
                </div>
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500">نوع التدقيق</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                        {{ $audit->audit_type_name }}
                    </span>
                </div>
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500">الحالة</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                        @if($audit->status === 'completed') bg-green-100 text-green-800
                        @elseif($audit->status === 'in_progress') bg-yellow-100 text-yellow-800
                        @elseif($audit->status === 'closed') bg-gray-100 text-gray-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ ucfirst(str_replace('_', ' ', $audit->status)) }}
                    </span>
                </div>
                @if($audit->severity)
                <div class="space-y-1">
                    <p class="text-sm font-medium text-gray-500">الأهمية</p>
                    <p class="text-base font-semibold text-gray-900">{{ $audit->severity }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Data & Information Review Section --}}
    @if($audit->audit_type === 'data_and_information')
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6 border-t-4 border-blue-600">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <div>
                        <h3 class="text-2xl font-bold">مراجعة البيانات والمعلومات</h3>
                        <p class="text-blue-100 text-sm">نموذج التحقق من صحة البيانات</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form action="{{ route('audits.items.store', $audit) }}" method="POST" class="mb-6 bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-lg border-2 border-blue-200 shadow">
                    @csrf
                    <div class="flex items-center mb-6 pb-4 border-b-2 border-blue-300">
                        <svg class="h-6 w-6 text-blue-600 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <h4 class="text-xl font-bold text-blue-900">إضافة عنصر بيانات جديد للمراجعة</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <label class="block text-blue-900 font-bold mb-3 flex items-center">
                                <svg class="h-5 w-5 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                نوع البيانات *
                            </label>
                            <input type="hidden" name="item_type" required>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3" data-group="data-item-type">
                                @foreach($itemTypes as $key => $label)
                                    <button type="button" data-value="{{ $key }}" class="w-full px-3 py-2 border-2 border-blue-200 rounded-lg text-blue-900 hover:bg-blue-50 hover:border-blue-400 transition">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-2">انقر لاختيار النوع، ثم أدخل القيمة.</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <label class="block text-blue-900 font-bold mb-3 flex items-center">
                                <svg class="h-5 w-5 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                قيمة البيانات *
                            </label>
                            <input type="text" name="item_value" class="w-full px-4 py-3 border-2 border-blue-300 rounded-lg focus:border-blue-500 focus:outline-none" placeholder="أدخل القيمة..." required>
                        </div>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-blue-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            حالة البيانات *
                        </label>
                        <div class="flex gap-6">
                            <label class="inline-flex items-center cursor-pointer bg-green-50 px-6 py-3 rounded-lg border-2 border-green-200 hover:bg-green-100 transition">
                                <input type="radio" name="is_correct" value="1" class="mr-3 w-5 h-5 text-green-600" required>
                                <span class="font-semibold text-green-800">صحيح ✓</span>
                            </label>
                            <label class="inline-flex items-center cursor-pointer bg-red-50 px-6 py-3 rounded-lg border-2 border-red-200 hover:bg-red-100 transition">
                                <input type="radio" name="is_correct" value="0" class="mr-3 w-5 h-5 text-red-600" required>
                                <span class="font-semibold text-red-800">غير صحيح ✗</span>
                            </label>
                        </div>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-blue-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                            </svg>
                            ملاحظات المدقق
                        </label>
                        <textarea name="auditor_notes" rows="3" class="w-full px-4 py-3 border-2 border-blue-300 rounded-lg focus:border-blue-500 focus:outline-none" placeholder="أضف ملاحظاتك هنا..."></textarea>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-blue-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                            توصية التصحيح
                        </label>
                        <textarea name="correction_recommendation" rows="3" class="w-full px-4 py-3 border-2 border-blue-300 rounded-lg focus:border-blue-500 focus:outline-none" placeholder="أضف توصياتك للتصحيح..."></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="flex items-center px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-lg font-bold rounded-lg hover:from-blue-700 hover:to-blue-800 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <svg class="h-6 w-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            إضافة عنصر البيانات
                        </button>
                    </div>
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
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6 border-t-4 border-green-600">
            <div class="bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <div>
                        <h3 class="text-2xl font-bold">تدقيق اللغة والتحرير</h3>
                        <p class="text-green-100 text-sm">نموذج مراجعة الأخطاء اللغوية والتنسيق</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form action="{{ route('audits.language.store', $audit) }}" method="POST" class="mb-6 bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-lg border-2 border-green-200 shadow">
                    @csrf

                    <div class="flex items-center mb-6 pb-4 border-b-2 border-green-300">
                        <svg class="h-6 w-6 text-green-600 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <h4 class="text-xl font-bold text-green-900">إضافة ملاحظة تدقيق لغوي</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <label class="block text-green-900 font-bold mb-3 flex items-center">
                                <svg class="h-5 w-5 ml-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                                فئة الملاحظة *
                            </label>
                            <input type="hidden" name="category" data-for="language" required>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3" data-group="language-category">
                                @foreach($languageCategories as $key => $label)
                                    <button type="button" data-value="{{ $key }}" class="w-full px-3 py-2 border-2 border-green-200 rounded-lg text-green-900 hover:bg-green-50 hover:border-green-400 transition">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-2">انقر لتحديد الفئة، ثم اكتب وصف الخطأ.</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <label class="block text-green-900 font-bold mb-3 flex items-center">
                                <svg class="h-5 w-5 ml-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                حالة الملاحظة
                            </label>
                            <select name="status" class="w-full px-4 py-3 border-2 border-green-300 rounded-lg focus:border-green-500 focus:outline-none">
                                <option value="">-- اختر الحالة --</option>
                                @foreach($languageStatuses as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-green-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            وصف الخطأ اللغوي *
                        </label>
                        <textarea name="error_description" rows="4" class="w-full px-4 py-3 border-2 border-green-300 rounded-lg focus:border-green-500 focus:outline-none" placeholder="اذكر تفاصيل الخطأ اللغوي أو التنسيق..." required></textarea>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-green-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            موقع الخطأ
                        </label>
                        <input type="text" name="location" class="w-full px-4 py-3 border-2 border-green-300 rounded-lg focus:border-green-500 focus:outline-none" placeholder="مثال: صفحة 5، السطر 12">
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-green-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                            اقتراح التصحيح اللغوي
                        </label>
                        <textarea name="correction_suggestion" rows="3" class="w-full px-4 py-3 border-2 border-green-300 rounded-lg focus:border-green-500 focus:outline-none" placeholder="اقترح الصيغة الصحيحة..."></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="flex items-center px-8 py-4 bg-gradient-to-r from-green-600 to-green-700 text-white text-lg font-bold rounded-lg hover:from-green-700 hover:to-green-800 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <svg class="h-6 w-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            إضافة ملاحظة لغوية
                        </button>
                    </div>
                </form>

                @if($audit->languageEntries->count() > 0)
                    <h4 class="font-bold mb-4">ملاحظات التدقيق اللغوي</h4>
                    <div class="space-y-4">
                        @foreach($audit->languageEntries as $entry)
                            <div class="border rounded-lg p-4 bg-yellow-50">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="px-2 py-1 text-sm rounded bg-blue-200 text-blue-800">{{ $entry->category_name }}</span>
                                        @if($entry->status)
                                            <span class="px-2 py-1 text-sm rounded bg-gray-200 text-gray-800">{{ $entry->status_name }}</span>
                                        @endif
                                        @if($entry->location)
                                            <span class="px-2 py-1 text-sm rounded bg-indigo-100 text-indigo-800">📍 {{ $entry->location }}</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('audits.language.destroy', [$audit, $entry]) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                                    </form>
                                </div>
                                <p class="text-gray-700 mt-2">{{ $entry->error_description }}</p>
                                @if($entry->correction_suggestion)
                                    <p class="text-sm text-green-700 mt-2"><strong>الاقتراح:</strong> {{ $entry->correction_suggestion }}</p>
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
        <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6 border-t-4 border-purple-600">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-4">
                <div class="flex items-center">
                    <svg class="h-8 w-8 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <div>
                        <h3 class="text-2xl font-bold">تدقيق الإجراءات</h3>
                        <p class="text-purple-100 text-sm">نموذج مراجعة تنفيذ الإجراءات والعمليات</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form action="{{ route('audits.procedure.store', $audit) }}" method="POST" class="mb-6 bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-lg border-2 border-purple-200 shadow">
                    @csrf

                    <div class="flex items-center mb-6 pb-4 border-b-2 border-purple-300">
                        <svg class="h-6 w-6 text-purple-600 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <h4 class="text-xl font-bold text-purple-900">إضافة نتيجة تدقيق إجرائي</h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <label class="block text-purple-900 font-bold mb-3 flex items-center">
                                <svg class="h-5 w-5 ml-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                فئة الإجراء *
                            </label>
                            <input type="hidden" name="category" data-for="procedure" required>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3" data-group="procedure-category">
                                @foreach($procedureCategories as $key => $label)
                                    <button type="button" data-value="{{ $key }}" class="w-full px-3 py-2 border-2 border-purple-200 rounded-lg text-purple-900 hover:bg-purple-50 hover:border-purple-400 transition">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-500 mt-2">انقر لتحديد الفئة، ثم أكمل الحقول أدناه.</p>
                        </div>
                        <div class="bg-white p-4 rounded-lg shadow-sm">
                            <label class="block text-purple-900 font-bold mb-3 flex items-center">
                                <svg class="h-5 w-5 ml-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                حالة التنفيذ *
                            </label>
                            <select name="status" class="w-full px-4 py-3 border-2 border-purple-300 rounded-lg focus:border-purple-500 focus:outline-none" required>
                                <option value="">-- اختر حالة التنفيذ --</option>
                                @foreach($procedureStatuses as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-purple-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                            </svg>
                            اسم الإجراء *
                        </label>
                        <input type="text" name="procedure_name" class="w-full px-4 py-3 border-2 border-purple-300 rounded-lg focus:border-purple-500 focus:outline-none" placeholder="أدخل اسم الإجراء..." required>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-purple-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            وصف النتيجة *
                        </label>
                        <textarea name="description" rows="4" class="w-full px-4 py-3 border-2 border-purple-300 rounded-lg focus:border-purple-500 focus:outline-none" placeholder="اذكر تفاصيل نتيجة تدقيق الإجراءات..." required></textarea>
                    </div>

                    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm">
                        <label class="block text-purple-900 font-bold mb-3 flex items-center">
                            <svg class="h-5 w-5 ml-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                            التوصية الإجرائية
                        </label>
                        <textarea name="recommendation" rows="3" class="w-full px-4 py-3 border-2 border-purple-300 rounded-lg focus:border-purple-500 focus:outline-none" placeholder="أضف توصياتك الإجرائية..."></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-purple-700 text-white text-lg font-bold rounded-lg hover:from-purple-700 hover:to-purple-800 shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <svg class="h-6 w-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            إضافة نتيجة إجرائية
                        </button>
                    </div>
                </form>

                @if($audit->procedureEntries->count() > 0)
                    <h4 class="font-bold mb-4">نتائج تدقيق الإجراءات</h4>
                    <div class="space-y-4">
                        @foreach($audit->procedureEntries as $entry)
                            <div class="border rounded-lg p-4 bg-purple-50">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <span class="px-2 py-1 text-sm rounded bg-purple-200 text-purple-800">{{ $entry->category_name }}</span>
                                        @if($entry->status)
                                            <span class="px-2 py-1 text-sm rounded
                                                @if($entry->status === 'approved') bg-green-200 text-green-800
                                                @elseif($entry->status === 'recommendation') bg-blue-200 text-blue-800
                                                @else bg-red-200 text-red-800
                                                @endif">
                                                {{ $entry->status_name }}
                                            </span>
                                        @endif
                                        <span class="px-2 py-1 text-sm rounded bg-indigo-100 text-indigo-800 font-semibold">{{ $entry->procedure_name }}</span>
                                    </div>
                                    <form action="{{ route('audits.procedure.destroy', [$audit, $entry]) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                                    </form>
                                </div>
                                <p class="text-gray-700 mt-2">{{ $entry->description }}</p>
                                @if($entry->recommendation)
                                    <p class="text-sm text-purple-700 mt-2"><strong>التوصية:</strong> {{ $entry->recommendation }}</p>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function setupGroup(groupSelector, inputSelector, nextFocusSelector, activeClasses) {
            const group = document.querySelector(groupSelector);
            if (!group) return;
            const input = document.querySelector(inputSelector);
            if (!input) return;
            const all = group.querySelectorAll('button[data-value]');
            all.forEach(function(btn){
                btn.addEventListener('click', function(e){
                    e.preventDefault();
                    const val = btn.getAttribute('data-value');
                    input.value = val;
                    // reset styles
                    all.forEach(function(b){ b.classList.remove(...activeClasses); });
                    // set active style
                    btn.classList.add(...activeClasses);
                    // focus next field
                    const next = document.querySelector(nextFocusSelector);
                    if (next) next.focus();
                });
            });
        }

        setupGroup('[data-group="data-item-type"]', 'input[name="item_type"]', 'input[name="item_value"]', ['ring-2','ring-blue-500','bg-blue-100','border-blue-300']);
        setupGroup('[data-group="language-category"]', 'input[name="category"][data-for="language"]', 'textarea[name="error_description"]', ['ring-2','ring-green-500','bg-green-100','border-green-300']);
        setupGroup('[data-group="procedure-category"]', 'input[name="category"][data-for="procedure"]', 'input[name="procedure_name"]', ['ring-2','ring-purple-500','bg-purple-100','border-purple-300']);
    });
</script>
@endsection
