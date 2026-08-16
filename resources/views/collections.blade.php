<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Store Collections</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Your CSS -->
    <link
        rel="stylesheet"
        href="{{ asset('assets/css/style.css') }}"
    >

</head>

<body>


    {{-- Navbar --}}
    @include('partials.navbar')


    <!-- Collections Section -->

    <section class="collections-page py-5">

        <div class="container">

            <div class="collections-container">

        <h1>Store Collections</h1>

        <p>
            Explore our latest collections and products.
        </p>

        <div class="text-end mb-4">

    <a
        href="{{ route('collections.create') }}"
        class="btn btn-outline-success"
    >
        + Add Collection
    </a>

</div>

</div>


            <div class="row g-4">

    @forelse($posts as $post)

        <div class="col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm">


                {{-- Product Image --}}

                @if($post->image)

                    <img
                        src="{{ asset('images/collections/' . $post->image) }}"
                        class="card-img-top"
                        alt="{{ $post->title }}"
                        style="height: 280px; object-fit: cover;"
                    >

                @else

                    <div
                        class="d-flex align-items-center justify-content-center"
                        style="
                            height: 280px;
                            background: #eeeeee;
                        "
                    >
                        No Image
                    </div>

                @endif


                <div class="card-body">


                    {{-- Category --}}

                    <span class="badge bg-success mb-2">

                        {{ $post->category }}

                    </span>


                    {{-- Title --}}

                    <h5 class="card-title" style="color: #d8f3dc;">

                        {{ $post->title }}

                    </h5>


                    {{-- Description --}}

                    <p class="card-text" style="color: #d8f3dc;">

                        {{ $post->body }}

                    </p>


                    {{-- Price --}}

                    <h5 class="mb-3" style="color: #d8f3dc;">

                        Rs. {{ number_format($post->price, 2) }}

                    </h5>


                    <button
                        class="btn btn-outline-success w-100"
                    >
                        View Collection
                    </button>


                </div>

            </div>

        </div>


    @empty

        <div class="col-12">

            <div class="alert alert-info text-center">

                No collections available yet.

            </div>

        </div>

    @endforelse

</div>

        </div>

    </section>


    {{-- Footer --}}
    @include('partials.footer')


    <!-- Bootstrap JS -->

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

</body>

</html>