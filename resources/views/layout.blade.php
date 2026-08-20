<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold"> Task Management System</h2>
            <p class="text-muted mb-0">
                Manage your tasks efficiently.
            </p>
        </div>

        <a href="{{ url('/tasks/create') }}" class="btn btn-success">
            + Add New Task
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Dashboard -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow border-0 bg-primary text-white">
                <div class="card-body text-center">
                    <h6>Total Tasks</h6>
                    <h2>12</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 bg-warning text-dark">
                <div class="card-body text-center">
                    <h6>In Progress</h6>
                    <h2>5</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow border-0 bg-success text-white">
                <div class="card-body text-center">
                    <h6>Completed</h6>
                    <h2>7</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Search -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2">

                <div class="col-md-8">
                    <input type="text"
                           class="form-control"
                           placeholder="Search task...">
                </div>

                <div class="col-md-4">
                    <select class="form-select">
                        <option>All Status</option>
                        <option>Pending</option>
                        <option>In Progress</option>
                        <option>Completed</option>
                    </select>
                </div>

            </div>
        </div>
    </div>

    <!-- Child Content -->
    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>