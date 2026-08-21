<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap 5 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body style="background-color: #111; min-height: 100vh;">

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div
        class="card shadow-lg border-0"
        style="max-width: 450px; width: 100%; border-radius: 15px;"
    >

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h1 class="fw-bold mb-2">Create Account</h1>

                <p class="text-muted mb-0">
                    Register a new account
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Name
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control form-control-lg"
                        placeholder="Enter your name"
                        required
                    >
                </div>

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
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control form-control-lg"
                        placeholder="Create a password"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label
                        for="password_confirmation"
                        class="form-label fw-semibold"
                    >
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control form-control-lg"
                        placeholder="Confirm your password"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-dark btn-lg w-100 fw-semibold"
                >
                    Register
                </button>
            </form>

            <p class="text-center text-muted mt-4 mb-0">
                Already have an account?
                <a
                    href="{{ route('login') }}"
                    class="text-decoration-none fw-semibold"
                >
                    Login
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