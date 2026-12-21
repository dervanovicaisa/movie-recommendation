
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3 shadow-sm">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand font-weight-bold" href="{{ route('home') }}">
            TRACK<span class="text-info">MOVIE</span>
        </a>

        <!-- Mobile menu -->
        <button class="navbar-toggler" type="button"
                data-toggle="collapse"
                data-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            @auth
                <!-- Links for logged-in users -->
                <ul class="navbar-nav mr-auto ml-lg-4">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('movie.store') }}">
                            Watchlist
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.profile') }}">
                            Profile
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('movie.explore') }}">
                            Explore
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('assistant.index') }}">
                            <i class="fas fa-robot"></i> AI Assistant
                        </a>
                     </li>

                </ul>

             
            <!-- User menu -->
            <ul class="navbar-nav">
               <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle"
                    href="#"
                    id="userDropdown"
                    role="button"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false">

                        <i class="fas fa-user-circle mr-1"></i>
                        {{ Auth::user()->name }}

                    </a>

                    <div class="dropdown-menu dropdown-menu-right"
                        aria-labelledby="userDropdown">

                        <a class="dropdown-item" href="{{ route('user.profile') }}">
                            <i class="fas fa-user mr-2"></i>
                            My Profile
                        </a>

                        <div class="dropdown-divider"></div>

                        <a class="dropdown-item text-danger"
                        href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                            <i class="fas fa-sign-out-alt mr-2"></i>
                            Logout
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}"
                            method="POST" class="d-none">
                            @csrf
                        </form>

                    </div>
                </li>
            </ul>



            @else
                <!-- Links for guests -->
                <ul class="navbar-nav ml-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                    <li class="nav-item ml-lg-2">
                        <a class="btn btn-primary" href="{{ route('register') }}">
                            Register
                        </a>
                    </li>

                </ul>
            @endauth

        </div>
    </div>
</nav>
