<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لیست اخبار</title>
    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.0.3/Vazirmatn-font-face.css');
        body { font-family: 'Vazirmatn', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; direction: rtl; text-align: right; }
        .container { max-width: 800px; width: 100%; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }
        .container h1 { text-align: center; color: #333; margin-bottom: 25px; font-size: 28px; font-weight: 700; }
        .news-item { background-color: #f9f9f9; border-radius: 8px; padding: 20px; margin-bottom: 20px; border: 1px solid #e1e1e1; }
        .news-item h2 { margin-top: 0; font-size: 22px; font-weight: 600; }
        .news-item p { color: #555; line-height: 1.6; }
        .read-more { display: inline-block; margin-top: 10px; color: #007bff; text-decoration: none; font-weight: 500; }
        .read-more:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>آخرین اخبار</h1>
        @forelse($news as $item)
            <div class="news-item">
                <h2>{{ $item->title }}</h2>
                <p>{{ \Illuminate\Support\Str::limit($item->content, 150) }}</p>
                <a href="{{ route('news.show', $item->id) }}" class="read-more">ادامه مطلب »</a>
            </div>
        @empty
            <p>هیچ خبری برای نمایش وجود ندارد.</p>
        @endforelse
    </div>
</body>
</html>
