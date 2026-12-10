<!DOCTYPE html>
<html>
<head>
    <title>Create Your Account | E-Shop</title>
    

    <link rel="stylesheet" href="{{ asset('css/pages/reg.css') }}">
</head>
<body>

<div class="card">
    <h2>E-Shop Register</h2>
    
    <form action="{{ route('register.submit') }}" method="POST">
        @csrf
        
        <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}">
        @error('name') <span class="error">{{ $message }}</span> @enderror

        <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}">
        @error('email') <span class="error">{{ $message }}</span> @enderror

        <input type="password" name="password" placeholder="Create Password">
        @error('password') <span class="error">{{ $message }}</span> @enderror

        <button type="submit">Create Account</button>
    </form>

    <div class="link">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
    </div>
</div>

</body>
</html>