<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>login</title>
</head>
<body>
    <h1>LOGIN</h1>
    <hr>

        {{-- ================== Form data ================== --}}
    <form action="{{ route('login') }}" method="post">
        @csrf
        @if (session('success'))
            <p style="color: green">{{ session('success') }}</p>
        @endif
        <label>Email</label><br>
        <input type="email" name="email" placeholder="hpi@gmail.com." value="{{ session('email') }}"><br><br>

        <label>Password</label><br>
        <input type="password" name="password" placeholder="....." value="{{ session('password') }}"><br><br>

        <button type="submit">Login</button>
    </form>
    <a href="{{ route('registerForm') }}">Register</a><br><br>
    
</body>
</html>