<!-- این قالب نمایش لیست اخبار و ابزارهای مدیریتی است -->

@extends('layouts.app') 
{{-- فرض بر این است که از قالب بندی پیش فرض لاراول (layouts.app) استفاده می‌کنید --}}

@section('content')
<div class="container mx-auto p-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">مدیریت اخبار</h1>
        
        <!-- دکمه ایجاد خبر جدید -->
        <a href="{{ route('admin.news.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300">
            + ایجاد خبر جدید
        </a>
    </div>

    <div class="bg-white shadow-xl rounded-lg overflow-hidden">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                <p class="font-bold">موفقیت</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if($newsItems->isEmpty())
            <div class="p-6 text-center text-gray-500">
                هیچ خبری برای نمایش وجود ندارد.
            </div>
        @else
            <table class="min-w-full leading-normal">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            عنوان
                        </th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider w-32">
                            تاریخ انتشار
                        </th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider w-40">
                            عملیات
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($newsItems as $news)
                    <tr class="hover:bg-gray-100 border-b border-gray-200">
                        <td class="px-5 py-5 text-sm">
                            {{ Str::limit($news->title, 70) }}
                        </td>
                        <td class="px-5 py-5 text-sm text-gray-600">
                            {{ $news->created_at->format('Y/m/d') }}
                        </td>
                        <td class="px-5 py-5 text-sm text-center">
                            <!-- دکمه ویرایش -->
                            <a href="{{ route('admin.news.edit', $news) }}" 
                               class="text-indigo-600 hover:text-indigo-900 mx-1">
                                ویرایش
                            </a>
                            
                            <!-- فرم حذف -->
                            <form action="{{ route('admin.news.destroy', $news) }}" method="POST" class="inline-block" onsubmit="return confirm('آیا مطمئنید که می‌خواهید این خبر را حذف کنید؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 mx-1">
                                    حذف
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
