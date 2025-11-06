<nav class="navbar navbar-light navbar-glass navbar-top navbar-expand">
    <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse" aria-expanded="false" aria-label="Toggle Navigation">
        <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
    </button>
    <a class="navbar-brand me-1 me-sm-3" href="{{ route('dashboard') }}">
        <div class="d-flex align-items-center">
            <img class="me-2" src="{{ asset('assets/images/icons/spot-illustrations/falcon.png') }}" alt="" width="40" />
            <span class="font-sans-serif text-primary">falcon</span>
        </div>
    </a>
    
    <!-- Search Box -->
    @include('layouts.partials.search-box')
    
    <!-- Navbar Icons -->
    @include('layouts.partials.navbar-icons')
</nav>