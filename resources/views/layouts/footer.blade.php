<footer id="footer" class="py-4">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-4 mb-3">
                <h5>TRACK<span>MOVIE</span></h5>
                <p>
                    Discover tv shows, explore new stories
                    and find your next favorite film.
                </p>
            </div>

            <div class="col-lg-4 col-md-4 mb-3">
                <h5>Quick Links</h5>
                <p>
                    <a href="{{ url('/') }}">Home</a><br>
                    <a href="{{ url('/movies') }}">Movies</a><br>
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </div>

            <div class="col-lg-4 col-md-4 mb-3">
                <h5>About Us</h5>
                <p>
                    Track Movie is your place to discover
                    tv shows and explore cinematic experiences.
                </p>
            </div>

        </div>

        <hr>

        <div class="text-center copyright">
            © {{ date('Y') }} TRACKMOVIE. All rights reserved.
        </div>
    </div>
</footer>
