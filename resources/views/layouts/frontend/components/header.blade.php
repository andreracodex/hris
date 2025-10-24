<!-- header start-->
<header class="landing-header">
    <div class="custom-container">
        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-light p-0" id="navbar-example2"><b><a class="navbar-brand"
                        href="javascript:void(0)"> <img class="img-fluid" src={{ asset($data[0]->value) }}
                            alt="{{ $data[3]->value }}">  {{ $data[3]->value }}  </a></b>
                    <ul class="landing-menu nav nav-pills">

                        <li class="nav-item menu-back">back<i class="fa fa-angle-right"></i></li>
                        <li class="nav-item"><a class="nav-link" href="#">Information</a></li>
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link">Dashboard ({{ Auth::user()->name }})</a>
                            @endauth
                        @endif
                    </ul>
                    @if (Route::has('login'))
                    <div class="buy-block">
                        @auth
                        <a class="btn-landing" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Log Out') }}</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        <div class="toggle-menu"><i class="fa fa-bars"></i></div>
                        @else
                        <a href="{{ route('login') }}" class="btn-landing">Log In</a>
                        <div class="toggle-menu"><i class="fa fa-bars"></i></div>
                        {{-- @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-landing">Reg</a>
                        @endif --}}
                        @endauth
                    </div>
                    @endif
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- header end-->
