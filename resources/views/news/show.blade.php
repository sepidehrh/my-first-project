<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }}</title>
    <style>
        @import url('https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.0.3/Vazirmatn-font-face.css');
        body { font-family: 'Vazirmatn', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: flex-start; min-height: 100vh; margin: 0; direction: rtl; text-align: right; }
        .container { max-width: 800px; width: 100%; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); margin-top: 50px; }
        .container h1 { color: #333; margin-bottom: 20px; font-size: 28px; font-weight: 700; }
        .content { color: #555; line-height: 1.8; font-size: 16px; margin-bottom: 20px; }
        .back-link { display: inline-block; color: #007bff; text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $news->title }}</h1>
        <div class="content">
            <p>{{ $news->content }}</p>
        </div>
        <a href="{{ route('news.index') }}" class="back-link">« بازگشت به لیست اخبار</a>
    </div>
</body>
</html>
