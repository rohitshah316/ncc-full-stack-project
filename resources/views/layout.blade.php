<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task List App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-dark">

<div class="container py-5">

    <!-- Header -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold text-white">
                Task List App
            </h2>

           

        </div>

        <a href="{{ route('tasks.create') }}"
           class="btn btn-primary">+ Add New Task</a>

    </div>

    <!-- Child Content -->
    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


@if(auth()->check())
    <div class="d-flex align-items-center gap-2">
        <span>
            Welcome, {{ auth()->user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf

            <button type="submit" class="btn btn-danger btn-sm">
                Logout
            </button>
        </form>
    </div>
@endif
</body>

</html>