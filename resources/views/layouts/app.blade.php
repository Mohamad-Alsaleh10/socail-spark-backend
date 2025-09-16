<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - Social Spark</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap');
        body {
            font-family: 'Tajawal', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-gray-100 flex flex-col shadow-lg">
        <div class="p-6 text-center border-b border-gray-700">
            <h1 class="text-3xl font-extrabold text-white">لوحة الإدارة</h1>
        </div>
        <nav class="flex-1 p-4">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition-colors duration-200">
                        <span class="mr-3">📊</span>
                        لوحة التحكم
                    </a>
                </li>
                <li>
                    <a href="{{ route('services.create') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition-colors duration-200">
                        <span class="mr-3">⚙️</span>
                        إضافة خدمة
                    </a>
                </li>
                <li>
                    <a href="{{ route('portfolio.create') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-800 transition-colors duration-200">
                        <span class="mr-3">💼</span>
                        إضافة مشروع
                    </a>
                </li>
            </ul>
        </nav>
        <div class="p-6 mt-auto border-t border-gray-700">
             <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center bg-red-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition-colors duration-200">
                    <span class="ml-2">🚪</span>
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <!-- Topbar -->
        <header class="bg-white shadow-md p-6 flex justify-between items-center sticky top-0 z-10">
            <h2 class="text-xl font-bold text-gray-800">إدارة المحتوى</h2>
            <div class="text-sm font-medium text-gray-600">
                مرحباً بك، {{ Auth::user()->name }}
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>

</div>

</body>
</html>
