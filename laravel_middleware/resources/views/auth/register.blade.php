<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    <hr>

    {{-- ================== Form data ================== --}}
    <form action="{{ route('register') }}" method="post">
        
        @csrf
        <span style="color: red">*</span>
        <label>Name</label><br>
        <input type="text" name="name" placeholder="hpi." value="{{ old('name') }}"><br><br>
        @error('name')
            <p style="color: red">{{ $message }}</p>
        @enderror

        <span style="color: red">*</span>
        <label>Email</label><br>
        <input type="email" name="email" placeholder="hpi@gmail.com." value="{{ old('email') }}"><br><br>
        @error('email')
            <p style="color: red">{{ $message }}</p>
        @enderror

        <span style="color: red">*</span>
        <label>Password</label><br>
        <input type="password" name="password" placeholder="....."><br><br>
        @error('password')
            <p style="color: red">{{ $message }}</p>
        @enderror

        <span style="color: red">*</span>
        <label>Select Role</label><br>
        <select name="role">
            <option value="select role">select role</option>
            <option value="admin">admin</option>
            <option value="client">client</option>
        </select><br><br>

        <button type="submit">Register Account</button>
    </form>
    <a href="{{ route('loginForm') }}">Login</a><br><br>
</body>
</html>