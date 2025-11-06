<div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end py-0" aria-labelledby="navbarDropdownUser">
    <div class="bg-white dark__bg-1000 rounded-2 py-2">
        <!-- <a class="dropdown-item" href="#!">Set status</a>
        <a class="dropdown-item" href="../pages/user/profile.html">Profile &amp; account</a>
        <a class="dropdown-item" href="#!">Feedback</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="../pages/user/settings.html">Settings</a> -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item">Logout</button>
        </form>
    </div>
</div>