<!-- این قالب فرم ایجاد خبر جدید است -->

@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">ایجاد خبر جدید</h1>

    <div class="bg-white shadow-xl rounded-lg p-6">
        <!-- فرم ارسال به متد store در NewsController -->
        <form action="{{ route('admin.news.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">عنوان خبر:</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="content" class="block text-gray-700 font-semibold mb-2">متن خبر:</label>
                <textarea id="content" name="content" rows="8"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          required>{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between items-center">
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition duration-300">
                    ذخیره خبر
                </button>
                <a href="{{ route('admin.news.index') }}" class="text-gray-600 hover:text-gray-800">
                    بازگشت به لیست
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
