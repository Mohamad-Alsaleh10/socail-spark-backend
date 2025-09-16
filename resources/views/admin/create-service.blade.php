@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">إضافة خدمة جديدة</h2>

    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        <div class="space-y-6">
            <div>
                <label for="title" class="block font-semibold mb-2 text-gray-700">عنوان الخدمة:</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block font-semibold mb-2 text-gray-700">وصف الخدمة:</label>
                <textarea name="description" id="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-red-500 @enderror" required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors duration-200">عودة</a>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors duration-200">حفظ الخدمة</button>
            </div>
        </div>
    </form>
</div>
@endsection
