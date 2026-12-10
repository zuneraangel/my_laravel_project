
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - My Ecommerce</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    

    <link rel="stylesheet" href="{{ asset('css/pages/login.css') }}">
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="brand">MyStore.</div>
        <h3 class="fw-bold mt-3">Welcome Back!</h3>
        <p class="text-secondary">Login to your account</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
            >
        </div>

        <button type="submit" class="btn login-btn w-100">
            Login Now
        </button>

    </form>

    <div class="text-center mt-4">
        <p class="text-secondary mb-0">
            Don't have an account?
            <a href="{{ url('/register') }}"
               class="text-decoration-none fw-semibold page-inline-style-1"
              >
                Register
            </a>
        </p>
    </div>

</div>

</body>
</html>
