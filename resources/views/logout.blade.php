@if (auth()->check())
    <span>Welcome, {{ auth()->user()->name }}</span>

    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf

        <button type="submit">
            Logout
        </button>
    </form>
@endif