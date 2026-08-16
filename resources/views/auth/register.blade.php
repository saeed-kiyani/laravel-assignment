<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Register - Store Website</title>


    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>


<body>


<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm">

                <div class="card-body p-4">


                    <h2 class="text-center mb-4" style="color: #2d6a4f;">
                        Create Account
                    </h2>


                    <!-- Success Message -->

                    @if(session('success'))

                        <div class="alert alert-success">

                            {{ session('success') }}

                        </div>

                    @endif


                    <!-- Validation Errors -->

                    @if($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach($errors->all() as $error)

                                    <li>
                                        {{ $error }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <!-- Register Form -->

                    <form
                        action="{{ route('register.submit') }}"
                        method="POST"
                    >

                        @csrf


                        <!-- Name -->

                        <div class="mb-3">

                            <label
                                for="name"
                                class="form-label"
                                style="color: #2d6a4f;"
                            >
                                Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name') }}"
                                required
                            >

                        </div>


                        <!-- Email -->

                        <div class="mb-3">

                            <label
                                for="email"
                                class="form-label"
                                style="color: #2d6a4f;"
                            >
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                            >

                        </div>


                        <!-- Password -->

                        <div class="mb-3">

                            <label
                                for="password"
                                class="form-label"
                                style="color: #2d6a4f;"
                            >
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                required
                            >

                        </div>


                        <!-- Confirm Password -->

                        <div class="mb-3">

                            <label
                                for="password_confirmation"
                                class="form-label"
                                style="color: #2d6a4f;"
                            >
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-outline-success w-100"
                        >
                            Register
                        </button>

                    </form>


                    <!-- Login Link -->

                    <p class="text-center mt-4 mb-0">

                        Already have an account?

                        <a href="{{ url('/') }}" style="color: #2d6a4f;">
                            Login
                        </a>

                    </p>


                </div>

            </div>

        </div>

    </div>

</div>


</body>

</html>