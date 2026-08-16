<footer class="site-footer">

    <div class="container">

        <div class="row align-items-center">

            <!-- Logo -->
            <div class="col-md-4 mb-3 mb-md-0">
                <h4 class="footer-logo">
                    ROSHAN SONS
                </h4>
            </div>


            <!-- Footer Text -->
            <div class="col-md-4 mb-3 mb-md-0 text-center">

                <p class="footer-text mb-0">
                    © {{ date('Y') }} Store Website.
                    All Rights Reserved.
                </p>

            </div>


            <!-- Footer Links -->
            <div class="col-md-4 text-md-end">

                <a href="{{ url('/') }}">
                    Home
                </a>

                <a href="#about">
                    About
                </a>

                @auth
                <a href="{{ route('collections') }}">
                    Store Collections
                </a>
                @endauth

                <a href="{{ route('contact') }}">
                    Contact
                </a>

            </div>

        </div>

    </div>

</footer>


<!-- Bootstrap JavaScript -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>


<!-- Custom JavaScript -->
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>