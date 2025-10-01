
<!DOCTYPE html>
<html lang="fa">

<head>
    <meta charset="UTF-8">
    <title>ورود</title>
    <link href="https://cdn.fontcdn.ir/Font/Persian/Vazir/Vazir.css" rel="stylesheet">
    <style>
    body {
       font-family: 'Vazir', sans-serif;
        background-color: #f6f8fa;
        display: black;
        align-items: center;
        justify-content: center;
        height: 100vh;
        margin: 0;
        text-align:center;
    }

    .form-container {
        background-color: white;
        padding: 30px 40px;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 287px;
        direction: rtl;  
        margin: auto;
    }

    h2 {
        text-align: center;
        margin-bottom: 24px;
        color: #333;
    }

    label {
        display: block;
        margin-bottom: 6px;
        color: #444;
    }

    input {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 16px;
        border: 1px solid #ccc;
        border-radius: 26px;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        background-color: #4e46e9ff;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 26px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.2s ease-in-out;
    }

    button:hover {
        background-color: #be9cf5ff;
    }
    </style>
</head>

<body>
    @if($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    @if (session('success'))
    <div style="background-color: #d4edda; color: #155724; padding: 10px; margin: 10px auto; border-radius: 8px; max-width: 300px;">
        {{ session('success') }}
    </div>
    @endif
    <div class="form-container">
        <h2>ورود</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf


            <label for="phone">شماره همراه</lable>
            <input type="tel" name="phone" id="phone" value="{{old('phone')}}">


            <label for="password">رمز عبور</label>
            <input type="password" id="password" name="password" >
 
             <a href="{{ route('password.reset.request') }}" class="btn">فراموشی رمز</a>


            <button type="submit">ورود</button>
        </form>
    </div>
</body>

</html>
