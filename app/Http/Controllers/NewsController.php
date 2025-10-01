<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class NewsController extends Controller
{
    /**
     * نمایش لیست تمام اخبار
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // دریافت تمام اخبار از پایگاه داده و مرتب کردن آنها بر اساس تاریخ جدید
        $newsItems = News::latest()->get();
        // ارسال اخبار به view مربوط به لیست اخبار
        return view('news.index', compact('newsItems'));
    }

    /**
     * نمایش جزئیات یک خبر خاص
     *
     * @param  \App\Models\News  $news
     * @return \Illuminate\View\View
     */
    public function show(News $news)
    {
        // ارسال یک خبر خاص به view مربوط به جزئیات خبر
        // لاراول به طور خودکار بر اساس شناسه (id) مدل را پیدا می‌کند
        return view('news.show', compact('news'));
    }
    
     public function adminIndex()
    {
        $newsItems = News::latest()->get();
        return view('admin.news.index', compact('newsItems'));
    }

    /**
     * نمایش فرم ایجاد خبر جدید
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * ذخیره خبر جدید در دیتابیس
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        
        News::create($validatedData);

        return Redirect::route('admin.news.index')->with('success', 'خبر با موفقیت ایجاد شد.');
    }

    /**
     * نمایش فرم ویرایش یک خبر خاص
     * @param \App\Models\News $news
     * @return \Illuminate\View\View
     */
    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    /**
     * به‌روزرسانی خبر در دیتابیس
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\News $news
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, News $news)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        
        $news->update($validatedData);

        return Redirect::route('admin.news.index')->with('success', 'خبر با موفقیت ویرایش شد.');
    }

    /**
     * حذف یک خبر از دیتابیس
     * @param \App\Models\News $news
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(News $news)
    {
        $news->delete();
        return Redirect::route('admin.news.index')->with('success', 'خبر با موفقیت حذف شد.');
    }
}


