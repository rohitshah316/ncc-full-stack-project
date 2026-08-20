@extends('layout')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow border-0">

            <div class="card-body">

                <h2 class="mb-4">Task Details</h2>

                <div class="mb-3">
                    <strong>ID:</strong>
                    {{ $task->id }}
                </div>

                <div class="mb-3">
                    <strong>Title:</strong>
                    {{ $task->title }}
                </div>

                <div class="mb-3">
                    <strong>Description:</strong>
                    <p class="mt-2">
                        {{ $task->description ?? 'No description provided.' }}
                    </p>
                </div>

                <div class="mb-4">
                    <strong>Status:</strong>
                    {{ $task->status }}
                </div>

                <a href="{{ route('tasks.index') }}"
                   class="btn btn-secondary">
                    Back to Tasks
                </a>

                <a href="{{ route('tasks.edit', $task) }}"
                   class="btn btn-warning">
                    Edit Task
                </a>

            </div>

        </div>

    </div>

</div>

@endsection