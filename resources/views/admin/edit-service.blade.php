@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">تعديل الخدمة</h2>

    <form action="{{ route('services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="title" class="block font-semibold mb-2 text-gray-700">عنوان الخدمة:</label>
                <input type="text" name="title" id="title" value="{{ old('title', $service->title) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block font-semibold mb-2 text-gray-700">وصف الخدمة:</label>
                <textarea name="description" id="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror" required>{{ old('description', $service->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors duration-200">عودة</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors duration-200">تحديث الخدمة</button>
            </div>
        </div>
    </form>
</div>
@endsection
