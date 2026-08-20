@extends('layout')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow border-0">

            <div class="card-body">

                <h2 class="mb-4">Edit Task</h2>

                @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form action="{{ route('tasks.update', $task) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label for="title" class="form-label">
                            Task Title
                        </label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control"
                               value="{{ old('title', $task->title) }}"
                               placeholder="Enter task title">

                    </div>

                    <div class="mb-3">

                        <label for="description" class="form-label">
                            Description
                        </label>

                        <textarea name="description"
                                  id="description"
                                  class="form-control"
                                  rows="5"
                                  placeholder="Enter task description">{{ old('description', $task->description) }}</textarea>

                    </div>

                    <div class="mb-3">

    <label for="status" class="form-label">
        Status
    </label>

    <select name="status"
            id="status"
            class="form-select">

        <option value="Pending"
                {{ old('status', $task->status) == 'Pending' ? 'selected' : '' }}>
            Pending
        </option>

        <option value="Completed"
                {{ old('status', $task->status) == 'Completed' ? 'selected' : '' }}>
            Completed
        </option>

    </select>

</div>

                    <a href="{{ route('tasks.index') }}"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Update Task
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection