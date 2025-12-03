<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top">
    <div class="container">

        <a class="navbar-brand text-danger fw-bold" href="{{ url('/') }}">
            <img src="{{ asset('images/MacheSoul_-removebg-preview.png') }}" width="60" height="40" alt="logo">
            MascheNSoul
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/services') }}">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
            </ul>

            <div class="ms-3">
                @auth
                    <span class="me-2">Hello, {{ Auth::user()->name }}!</span>
                    <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-outline-dark btn-sm">Login</a>
                    <a href="{{ url('/register') }}" class="btn btn-danger btn-sm">Register</a>
                @endauth


            </div>
        </div>
    </div>
</nav>
