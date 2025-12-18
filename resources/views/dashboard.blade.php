@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header Section --}}
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">نظام التدقيق المتكامل</h1>
        <p class="text-xl text-gray-600">مرحباً بك في نظام إدارة التدقيق الشامل</p>
    </div>

    {{-- Quick Actions --}}
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">إجراءات سريعة</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Create New Audit --}}
            <a href="{{ route('audits.create') }}" class="group block bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 p-6 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <div class="mr-4 text-right flex-1">
                        <h3 class="text-xl font-bold text-white">إنشاء تدقيق جديد</h3>
                        <p class="text-blue-100 mt-1">ابدأ تدقيق جديد لأي نوع من الفئات</p>
                    </div>
                </div>
            </a>

            {{-- View All Audits --}}
            <a href="{{ route('audits.index') }}" class="group block bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 p-6 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-12 w-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                    <div class="mr-4 text-right flex-1">
                        <h3 class="text-xl font-bold text-white">عرض جميع التدقيقات</h3>
                        <p class="text-green-100 mt-1">استعرض وإدارة جميع عمليات التدقيق</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Audit Categories --}}
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">فئات التدقيق</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Language & Editing Audit --}}
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden border-t-4 border-green-500">
                <div class="p-6">
                    <div class="flex items-center justify-center mb-4">
                        <div class="bg-green-100 rounded-full p-4">
                            <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-2">تدقيق اللغة والتحرير</h3>
                    <p class="text-gray-600 text-center mb-4">مراجعة النصوص والتنسيق والأخطاء الإملائية</p>
                    <div class="text-center">
                        <span class="inline-block bg-green-50 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Language & Edit</span>
                    </div>
                </div>
            </div>

            {{-- Procedural Audit --}}
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden border-t-4 border-purple-500">
                <div class="p-6">
                    <div class="flex items-center justify-center mb-4">
                        <div class="bg-purple-100 rounded-full p-4">
                            <svg class="h-10 w-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-2">تدقيق الإجراءات</h3>
                    <p class="text-gray-600 text-center mb-4">مراجعة تواصل الشركة وأرشفة القضايا</p>
                    <div class="text-center">
                        <span class="inline-block bg-purple-50 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold">Procedure</span>
                    </div>
                </div>
            </div>

            {{-- Data & Information Review --}}
            <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden border-t-4 border-blue-500">
                <div class="p-6">
                    <div class="flex items-center justify-center mb-4">
                        <div class="bg-blue-100 rounded-full p-4">
                            <svg class="h-10 w-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-2">مراجعة البيانات والمعلومات</h3>
                    <p class="text-gray-600 text-center mb-4">التحقق من صحة البيانات والمعلومات</p>
                    <div class="text-center">
                        <span class="inline-block bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">Data & Information</span>
                    </div>
                </div>
            </div>


        </div>
    </div>

    {{-- System Features --}}
    <div class="mb-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">مميزات النظام</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- Feature 1 --}}
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 text-center">
                <div class="bg-blue-500 rounded-full p-3 inline-block mb-3">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-800 mb-2">تدقيق متعدد الأنواع</h4>
                <p class="text-sm text-gray-600">3 أنواع مختلفة من التدقيق</p>
            </div>

            {{-- Feature 2 --}}
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 text-center">
                <div class="bg-green-500 rounded-full p-3 inline-block mb-3">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-800 mb-2">تقارير شاملة</h4>
                <p class="text-sm text-gray-600">إنشاء تقارير مفصلة لكل تدقيق</p>
            </div>

            {{-- Feature 3 --}}
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 text-center">
                <div class="bg-purple-500 rounded-full p-3 inline-block mb-3">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-800 mb-2">إدارة مرنة</h4>
                <p class="text-sm text-gray-600">تتبع الحالة والتوصيات</p>
            </div>

            {{-- Feature 4 --}}
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-6 text-center">
                <div class="bg-orange-500 rounded-full p-3 inline-block mb-3">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h4 class="font-bold text-gray-800 mb-2">آمن وموثوق</h4>
                <p class="text-sm text-gray-600">حماية البيانات والمعلومات</p>
            </div>

        </div>
    </div>

    {{-- Statistics Section --}}
    <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-lg shadow-xl p-8 text-white">
        <h2 class="text-2xl font-bold mb-6 text-center">إحصائيات سريعة</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-4xl font-bold mb-2">{{ \App\Models\Audit::count() }}</div>
                <div class="text-gray-300">إجمالي التدقيقات</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold mb-2 text-green-400">{{ \App\Models\Audit::where('status', 'completed')->count() }}</div>
                <div class="text-gray-300">تدقيقات مكتملة</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold mb-2 text-yellow-400">{{ \App\Models\Audit::where('status', 'in_progress')->count() }}</div>
                <div class="text-gray-300">قيد التنفيذ</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold mb-2 text-blue-400">{{ \App\Models\Audit::where('status', 'pending')->count() }}</div>
                <div class="text-gray-300">في الانتظار</div>
            </div>
        </div>
    </div>

</div>
@endsection