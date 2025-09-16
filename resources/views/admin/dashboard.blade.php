@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- إشعارات الحالة -->
    @if (session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('status') }}</span>
        </div>
    @endif

    <!-- إحصائيات سريعة -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow-lg rounded-xl p-6 text-center transition-transform transform hover:scale-105">
            <h3 class="text-gray-500 font-medium text-lg">عدد الخدمات</h3>
            <p class="text-4xl font-bold mt-2">{{ $servicesCount }}</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6 text-center transition-transform transform hover:scale-105">
            <h3 class="text-gray-500 font-medium text-lg">عدد المشاريع</h3>
            <p class="text-4xl font-bold mt-2">{{ $portfolioCount }}</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6 text-center transition-transform transform hover:scale-105">
            <h3 class="text-gray-500 font-medium text-lg">عدد الرسائل</h3>
            <p class="text-4xl font-bold mt-2">{{ $messagesCount }}</p>
        </div>
    </div>

    <!-- جدول الخدمات -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">الخدمات</h2>
            <a href="{{ route('services.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors duration-200">
                إضافة خدمة جديدة
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr class="text-right text-gray-600">
                        <th class="px-4 py-3 font-semibold">#</th>
                        <th class="px-4 py-3 font-semibold text-right">عنوان الخدمة</th>
                        <th class="px-4 py-3 font-semibold text-right">الوصف</th>
                        <th class="px-4 py-3 font-semibold text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($services as $service)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4">{{ $loop->iteration }}</td>
                        <td class="px-4 py-4 font-medium text-gray-900">{{ $service->title }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ Str::limit($service->description, 50) }}</td>
                        <td class="px-4 py-4 text-center">
                            <a href="{{ route('services.edit', $service->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200 text-sm">تعديل</a>
                            <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="inline-block" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors duration-200 text-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                            لا توجد خدمات متاحة حالياً.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- جدول المشاريع -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">المشاريع</h2>
            <a href="{{ route('portfolio.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors duration-200">
                إضافة مشروع جديد
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr class="text-right text-gray-600">
                        <th class="px-4 py-3 font-semibold">#</th>
                        <th class="px-4 py-3 font-semibold text-right">صورة</th>
                        <th class="px-4 py-3 font-semibold text-right">عنوان المشروع</th>
                        <th class="px-4 py-3 font-semibold text-right">الوصف</th>
                        <th class="px-4 py-3 font-semibold text-right">رابط المشروع</th>
                        <th class="px-4 py-3 font-semibold text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($portfolios as $portfolio)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4">{{ $loop->iteration }}</td>
                        <td class="px-4 py-4">
                            @if($portfolio->image)
                                <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-16 h-16 object-cover rounded-md shadow-sm">
                            @else
                                <span class="text-gray-400">لا توجد صورة</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 font-medium text-gray-900">{{ $portfolio->title }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ Str::limit($portfolio->description, 50) }}</td>
                        <td class="px-4 py-4">
                            @if($portfolio->link)
                                <a href="{{ $portfolio->link }}" target="_blank" class="text-blue-500 hover:text-blue-700 underline transition-colors duration-200">زيارة</a>
                            @else
                                <span class="text-gray-400">لا يوجد رابط</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center">
                            <a href="{{ route('portfolio.edit', $portfolio->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors duration-200 text-sm">تعديل</a>
                            <form action="{{ route('portfolio.destroy', $portfolio->id) }}" method="POST" class="inline-block" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-colors duration-200 text-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                            لا توجد مشاريع متاحة حالياً.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- جدول الرسائل -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">الرسائل المستلمة</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr class="text-right text-gray-600">
                        <th class="px-4 py-3 font-semibold">#</th>
                        <th class="px-4 py-3 font-semibold text-right">الاسم</th>
                        <th class="px-4 py-3 font-semibold text-right">البريد</th>
                        <th class="px-4 py-3 font-semibold text-right">رقم الهاتف</th>
                        <th class="px-4 py-3 font-semibold text-right">الخدمة</th>
                        <th class="px-4 py-3 font-semibold text-right">الرسالة</th>
                        <th class="px-4 py-3 font-semibold text-right">تاريخ الإرسال</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($messages as $message)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4">{{ $loop->iteration }}</td>
                        <td class="px-4 py-4 font-medium text-gray-900">{{ $message->name }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $message->email }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $message->phone ?? 'لا يوجد' }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $message->service }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ Str::limit($message->message, 50) }}</td>
                        <td class="px-4 py-4 text-gray-600">{{ $message->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-gray-500">
                            لا توجد رسائل مستلمة حالياً.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
