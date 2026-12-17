<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سیستم ته ننوتل | د آمریت راپورونه</title>
    <style>
        * { box-sizing: border-box; }
        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            place-items: center;
            color: #17233b;
            background: linear-gradient(135deg, #102a43, #087e75);
            font-family: Tahoma, Arial, sans-serif;
        }
        .login {
            width: min(100%, 430px);
            padding: 32px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 16px 48px rgb(0 0 0 / 20%);
        }
        h1 { margin-top: 0; color: #102a43; font-size: 25px; }
        p { color: #68778d; line-height: 1.7; }
        label { display: block; margin: 17px 0 7px; font-weight: 700; }
        input { width: 100%; padding: 11px; border: 1px solid #bcc9d8; border-radius: 7px; font: inherit; }
        button { width: 100%; margin-top: 22px; padding: 12px; color: #fff; background: #087e75; border: 0; border-radius: 7px; font: inherit; cursor: pointer; }
        .error { margin-top: 5px; color: #a63d40; font-size: 14px; }
    </style>
</head>
<body>
    <main class="login">
        <h1>د آمریت راپورونه</h1>
        <p>خپل حساب ته ننوځئ، راپورونه ثبت یا وڅېړئ او له ریاست سره یې شریک کړئ.</p>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">برېښنالیک</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="password">پټنوم</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <label>
                <input type="checkbox" name="remember" value="1" style="width:auto">
                ما په یاد وساته
            </label>
            <button type="submit">ننوتل</button>
        </form>
    </main>
</body>
</html>
