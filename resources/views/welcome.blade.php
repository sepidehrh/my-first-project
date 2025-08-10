<!DOCTYPE html>
<html lang="fa">

<head>
    <meta charset="UTF-8">
    <title>خوش امدید </title>
    <link href="https://cdn.fontcdn.ir/Font/Persian/Vazir/Vazir.css" rel="stylesheet">
    <style>
    body {
        font-family: 'Vazir', sans-serif;
        background-color: #f6f8fa;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        margin: 0;
    }

    .form-container {
        background-color: white;
        padding: 30px 40px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 156px;
        direction: rtl;
    }
    .btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #4f46e5;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-family: 'Vazir', sans-serif;
    transition: background-color 0.3s ease;
     }
    .btn:hover {
    background-color: #4338ca;
    }
    </style>
</head>

<body>
    <div class="form-container">
        
        <form>
            @csrf
            <a href="{{ route('register') }}" class="btn">ثبت‌نام</a>
            <a href="{{ route('login') }}" class="btn">ورود</a>
        </form>
    </div>
</body>

</html>

