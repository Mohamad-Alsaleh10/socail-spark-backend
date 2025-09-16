@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">تعديل المشروع</h2>

    <form action="{{ route('portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label for="title" class="block font-semibold mb-2 text-gray-700">عنوان المشروع:</label>
                <input type="text" name="title" id="title" value="{{ old('title', $portfolio->title) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-500 @enderror" required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block font-semibold mb-2 text-gray-700">وصف المشروع:</label>
                <textarea name="description" id="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror" required>{{ old('description', $portfolio->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="link" class="block font-semibold mb-2 text-gray-700">رابط المشروع (اختياري):</label>
                <input type="url" name="link" id="link" value="{{ old('link', $portfolio->link) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500 @error('link') border-red-500 @enderror">
                @error('link')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block font-semibold mb-2 text-gray-700">صورة المشروع (اختياري):</label>
                <input type="file" name="image" id="image" class="w-full text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                @if($portfolio->image)
                    <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="mt-4 w-40 h-40 object-cover rounded-lg shadow-sm border border-gray-200">
                @endif
            </div>

            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-medium hover:bg-gray-600 transition-colors duration-200">عودة</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors duration-200">تحديث المشروع</button>
            </div>
        </div>
    </form>
</div>
@endsection
