@php
    use Illuminate\Support\Facades\Auth;
@endphp
<nav class="navbar navbar-expand-lg custom-navbar fixed-top">

    <div class="container-fluid px-lg-5">

        <!-- Logo -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <div class="brand-logo">
                ROSHAN SONS
            </div>
        </a>


        <!-- Mobile Toggle Button -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>


        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Center Menu -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a
                        class="nav-link active"
                        href="{{ url('/') }}"
                    >
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#about"
                    >
                        About
                    </a>
                </li>

                @auth

<li class="nav-item">

    <a
        class="nav-link"
        href="{{ route('collections') }}"
    >
        Store Collections
    </a>

</li>

@endauth

                <li class="nav-item">
                    <a href="{{ route('contact') }}" class="nav-link">
    Contact
</a>
                </li>

            </ul>


            <!-- Login Button -->
            <div class="navbar-login">

                @guest

    <!-- Login Button -->

    <button
        type="button"
        class="btn btn-outline-success"
        data-bs-toggle="modal"
        data-bs-target="#loginModal"
    >
        Login
    </button>

@endguest


@auth

    <div class="navbar-user">

        <span>
            Welcome, {{ Auth::user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn btn-outline-success">
                Logout
            </button>
        </form>

    </div>

@endauth

            </div>

        </div>

    </div>

</nav>

<!-- =========================================
     LOGIN MODAL
========================================= -->

@guest

<div
    class="modal fade"
    id="loginModal"
    tabindex="-1"
    aria-labelledby="loginModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">


            <!-- Modal Header -->

            <div class="modal-header">

                <h5
                    class="modal-title"
                    id="loginModalLabel"
                >
                    Login
                </h5>

                <button
                    type="button"
                    class="btn-close" 
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>


            <!-- Modal Body -->

            <div class="modal-body">


                <!-- Login Errors -->

                @if($errors->any())

                    <div class="alert alert-danger">

                        @foreach($errors->all() as $error)

                            <div>
                                {{ $error }}
                            </div>

                        @endforeach

                    </div>

                @endif


                <!-- Login Form -->

                <form
                    action="{{ route('login') }}"
                    method="POST"
                >

                    @csrf


                    <!-- Email -->

                    <div class="mb-3">

                        <label
                            for="loginEmail"
                            class="form-label"
                        >
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="loginEmail"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                        >

                    </div>


                    <!-- Password -->

                    <div class="mb-3">

                        <label
                            for="loginPassword"
                            class="form-label"
                        >
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="loginPassword"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <!-- Remember Me -->

                    <div class="form-check mb-3">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="form-check-input"
                            id="remember"
                        >

                        <label
                            class="form-check-label"
                            for="remember"
                        >
                            Remember me
                        </label>

                    </div>


                    <!-- Login Button -->

                    <button
                        type="submit"
                        class="btn btn-outline-success w-100"
                    >
                        Login
                    </button>

                </form>


                <!-- Register Link -->

                <div class="text-center mt-3">

                    <span>
                        Don't have an account?
                    </span>

                    <a href="{{ route('register') }}">
                        Sign Up
                    </a>

                </div>


            </div>

        </div>

    </div>

</div>

@endguest