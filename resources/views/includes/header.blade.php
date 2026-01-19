<nav class="navbar navbar-inverse navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="{{ url('/') }}">
        <i class="fas fa-balance-scale"></i> ResolveX
      </a>
    </div>

    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="nav navbar-nav navbar-right">
        @if(Session::has('alogin'))
            {{-- Admin is logged in --}}
            <li>
                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a>
            </li>
            <li>
                <a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        @elseif(Auth::check())
            {{-- User is logged in --}}
            <li>
                <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
             <li>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('user-logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="user-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        @else
            {{-- Guest --}}
            <li>
            <a href="{{ url('users/login') }}"><i class="fas fa-user"></i> User Login</a>
            </li>
            <li>
            <a href="{{ url('users/register') }}"><i class="fas fa-user-plus"></i> Register</a>
            </li>
            <li>
            <a href="{{ url('admin/login') }}"><i class="fas fa-lock"></i> Admin Login</a>
            </li>
        @endif
      </ul>
    </div>
  </div>
</nav>
