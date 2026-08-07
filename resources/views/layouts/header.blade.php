<nav>
    <a class="logo" href="{{ route('home') }}">My Blog</a>

    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('posts.index') }}">Posts</a>

    @auth
        <a href="{{ route('admin.index') }}">Admin</a>
        <a href="{{ route('categories.index') }}">Categories</a>
        <a href="{{ route('profile.edit') }}">Profile</a>
        <span style="color:#6e6e73; font-size:13px;">Halo, {{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-gray btn-sm" style="background:transparent; border:none; color:#6e6e73; cursor:pointer;">Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Register</a>
    @endauth
</nav>
