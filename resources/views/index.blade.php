@php
    $title = 'Home - Store Website';
@endphp

@include('partials.header')

@include('partials.navbar')


<!-- =========================
     HERO VIDEO SECTION
========================= -->

<section class="hero-section">

    <!-- Background Video -->
    <video
        class="hero-video"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
    >
        <source
            src="{{ asset('assets/videos/hero.mp4') }}"
            type="video/mp4"
        >

        Your browser does not support the video tag.
    </video>


    <!-- Dark Overlay -->
    <div class="hero-overlay"></div>


    <!-- Hero Content -->
    <div class="hero-content">

        <h1>
            Welcome to Our Store
        </h1>

        <p>
            Discover our premium collection.
        </p>

        <a href="#about" class="btn btn-outline-success">
            Explore More
        </a>

    </div>

</section>


<!-- =========================
     ABOUT SECTION
========================= -->

<section class="about-section" id="about">

    <div class="container-fluid">

        <div class="row align-items-center g-0">


            <!-- =========================
                 LEFT IMAGE
            ========================== -->

            <div class="col-lg-6">

                <div class="about-image">
    <img src="{{ asset('assets/images/about.jpeg') }}" alt="About Us">
</div>

            </div>


            <!-- =========================
                 RIGHT CONTENT
            ========================== -->

            <div class="col-lg-6">

                <div class="about-content">

                    <span class="about-subtitle">
                        WHO WE ARE
                    </span>

                    <h2>
                        About Us
                    </h2>

                    <p>
                        We are dedicated to providing quality products
                        and an exceptional shopping experience for our
                        customers.
                    </p>

                    <p>
                        Our collection is carefully selected to bring
                        style, quality and value together in one place.
                        We continuously work to provide our customers
                        with products they can trust.
                    </p>

                    <a
                        href="{{ url('/about') }}"
                        class="btn btn-outline-success"
                    >
                        Show More
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


@include('partials.footer')