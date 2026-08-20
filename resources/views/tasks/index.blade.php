@extends('layout')

@section('content')

<div class="card shadow border-0">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2 class="mb-0">Task List</h2>

            <a href="{{ route('tasks.create') }}" class="btn btn-success">
                + Add New Task
            </a>

        </div>

       @if(session('success'))
    <div class="alert alert-success" id="success-message">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(function () {
            const message = document.getElementById('success-message');

            if (message) {
                message.style.display = 'none';
            }
        }, 3000);
    </script>
@endif

        <div class="table-responsive">

            <table class="table table-hover align-middle">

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

                    @forelse($tasks as $task)

                        <tr>

                            <td>{{ $task->id }}</td>

                            <td>
                                <strong>{{ $task->title }}</strong>
                            </td>

                            <td>
                                {{ $task->description }}
                            </td>

                            <td>
    @if($task->status === 'Completed')

        <span class="badge bg-success">
            Completed
        </span>

    @else

        <span class="badge bg-warning text-dark">
            Pending
        </span>

    @endif
</td>

                            <td>

                                <a href="{{ route('tasks.show', $task) }}"
                                   class="btn btn-info btn-sm">
                                    Show
                                </a>

                                <a href="{{ route('tasks.edit', $task) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('tasks.destroy', $task) }}"
                                      method="POST"
                                      style="display:inline;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this task?')">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                No tasks found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection