@extends('layout')
@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="mb-4">Basic Form</h2>

            <form>
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" 
                           placeholder="Enter your name">
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" rows="3"
                              placeholder="Enter your address"></textarea>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email"
                           placeholder="Enter your email">
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-primary">
                    Submit
                </button>
            </form>

        </div>
    </div>
</div>

@endsection