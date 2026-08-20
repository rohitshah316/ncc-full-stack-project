<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Task List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-body p-4">

            <h2 class="mb-4">
                Task List
            </h2>


            <!-- SUCCESS MESSAGE -->

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif


            <!-- ADD NEW TASK -->

            <a href="/laravel-fullstack/public/tasks/create"
               class="btn btn-success mb-3">

                Add New Task

            </a>


            <!-- TABLE -->

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>

                        <th>Title</th>

                        <th>Description</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>


                    <!-- TASK 1 -->

                    <tr>

                        <th>1</th>

                        <td>
                            Complete Laravel Project
                        </td>

                        <td>
                            Create a Laravel CRUD application
                        </td>

                        <td>

                            <span class="badge bg-warning text-dark">
                                In Progress
                            </span>

                        </td>

                        <td>

                            <a href="/laravel-fullstack/public/tasks/1"
                               class="btn btn-info btn-sm">

                                Show

                            </a>


                            <a href="/laravel-fullstack/public/tasks/1/edit"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>


                            <form action="/laravel-fullstack/public/tasks/1"
                                  method="POST"
                                  style="display:inline;">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete Task 1?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>


                    <!-- TASK 2 -->

                    <tr>

                        <th>2</th>

                        <td>
                            Study PHP
                        </td>

                        <td>
                            Learn PHP fundamentals
                        </td>

                        <td>

                            <span class="badge bg-secondary">
                                Pending
                            </span>

                        </td>

                        <td>

                            <a href="/laravel-fullstack/public/tasks/2"
                               class="btn btn-info btn-sm">

                                Show

                            </a>


                            <a href="/laravel-fullstack/public/tasks/2/edit"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>


                            <form action="/laravel-fullstack/public/tasks/2"
                                  method="POST"
                                  style="display:inline;">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete Task 2?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>


                    <!-- TASK 3 -->

                    <tr>

                        <th>3</th>

                        <td>
                            Create Database
                        </td>

                        <td>
                            Create MySQL database for the project
                        </td>

                        <td>

                            <span class="badge bg-success">
                                Completed
                            </span>

                        </td>

                        <td>

                            <a href="/laravel-fullstack/public/tasks/3"
                               class="btn btn-info btn-sm">

                                Show

                            </a>


                            <a href="/laravel-fullstack/public/tasks/3/edit"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>


                            <form action="/laravel-fullstack/public/tasks/3"
                                  method="POST"
                                  style="display:inline;">

                                @csrf

                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete Task 3?')">

                                    Delete

                                </button>

                            </form>

                        </td>

                    </tr>


                    
                </tbody>

            </table>

        </div>

    </div>

</div>
@extends('layout')

@section('content')

<div class="card shadow border-0">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1</td>

                        <td>
                            <strong>Complete Laravel Project</strong>
                        </td>

                        <td>
                            Create a Laravel CRUD application
                        </td>

                        <td>
                            <span class="badge bg-warning text-dark">
                                In Progress
                            </span>
                        </td>

                        <td>
                            <div class="btn-group">
                                <a href="#" class="btn btn-info btn-sm">
                                    Show
                                </a>

                                <a href="#" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <button class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </div>
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

<nav class="mt-4">
    <ul class="pagination justify-content-center">

        <li class="page-item disabled">
            <a class="page-link">Previous</a>
        </li>

        <li class="page-item active">
            <a class="page-link">1</a>
        </li>

        <li class="page-item">
            <a class="page-link">2</a>
        </li>

        <li class="page-item">
            <a class="page-link">Next</a>
        </li>

    </ul>
</nav>

@endsection
</body>

</html>