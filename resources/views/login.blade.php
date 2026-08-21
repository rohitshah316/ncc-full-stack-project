<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body style="background-color: #111; min-height: 100vh;">

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card shadow-lg border-0" style="max-width: 450px; width: 100%; border-radius: 15px;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h1 class="fw-bold mb-2">Login</h1>

                <p class="text-muted mb-0">
                    Login to your account
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control form-control-lg"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control form-control-lg"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-dark btn-lg w-100 fw-semibold"
                >
                    Login
                </button>
            </form>

            <p class="text-center text-muted mt-4 mb-0">
                Don't have an account?
                <a
                    href="{{ route('register') }}"
                    class="text-decoration-none fw-semibold"
                >
                    Register
                </a>
            </p>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>