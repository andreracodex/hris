<!-- Page Header Start-->
<div class="page-main-header close_icon">
    <div class="main-header-right row m-0">
        <div class="main-header-left">
            <div class="logo-wrapper">
                <a href="{{ route('frontend') }}">
                    <img class="img-fluid" src="{{ asset($data[39]->value)}}" width="auto" height="auto" alt="logo-bright">
                </a></div>
            <div class="dark-logo-wrapper">
                <a href="{{ route('frontend') }}">
                    <img class="img-fluid" src="{{ asset($data[40]->value)}}" width="auto" height="auto" alt="logo-dark">
                </a>
            </div>
            <div class="toggle-sidebar">
                <i class="status_toggle middle" data-feather="align-center" id="sidebar-toggle"></i>
            </div>
        </div>
        <div class="left-menu-header col">
            <ul>
                <li>
                    <form class="form-inline search-form">
                        <div class="search-bg"><i class="fa fa-search"></i>
                            <input class="form-control-plaintext" placeholder="Search here.....">
                        </div>
                    </form><span class="d-sm-none mobile-search search-bg"><i class="fa fa-search"></i></span>
                </li>
            </ul>
        </div>
        <div class="nav-right col pull-right right-menu p-0">
            <ul class="nav-menus">
                <li><a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()"><i
                            data-feather="maximize"></i></a></li>
                <li class="onhover-dropdown">
                    <div class="bookmark-box"><i data-feather="flag"></i></div>
                        <div class="bookmark-dropdown onhover-show-div">
                            <ul class="m-t-5">
                                <li class="add-to-bookmark">
                                    <i class="bookmark-icon" data-feather="flag"></i>Change Language
                                    <span class="pull-right">
                                        <a href="#">
                                            @if(session()->get('locale') == 'en') "English"
                                            @else "Indonesia"
                                            @endif
                                        </a>
                                    </span>
                                </li>
                            </ul>
                            <select class="form-control changelang">
                                <option value="en" {{ session()->get('locale') == 'en' ? 'selected' : '' }}>English</option>
                                <option value="id" {{ session()->get('locale') == 'id' ? 'selected' : '' }}>Indonesia</option>
                                <option value="ch" {{ session()->get('locale') == 'ch' ? 'selected' : '' }}>Chinese</option>
                            </select>
                        </div>
                    
                </li>
                <?php
                $con = contract();
                $count = counts_contract();
                ?>
                <li class="onhover-dropdown">
                    <div class="notification-box"><i data-feather="bell"></i>
                        @if($count !=null)
                            <span class="dot-animated"></span>
                        @endif
                    </div>
                    @if(Auth::user()->user_type=="user")
                    <ul class="notification-dropdown onhover-show-div">
                        <li>
                            <p class="f-w-700 mb-0">You have Notifications<span
                                    class="pull-right badge badge-primary badge-pill"></span></p>
                        </li>
                        @foreach ( $con as $result)
                            <li class="noti-danger">
                                <div class="media"><span class="notification-bg bg-light-danger"><i
                                            data-feather="user-check"> </i></span>
                                    <div class="media-body">
                                        <p>Your Contract Will End Soon</p><span>{{ $result->end_contract }}</span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    @endif
                </li>
                <li>
                    <div class="mode"><i class="fa fa-moon-o"></i></div>
                </li>
                <li class="onhover-dropdown"><i data-feather="message-square"></i>
                    <ul class="chat-dropdown onhover-show-div">
                        {{-- <li>
                            <div class="media"><img class="img-fluid rounded-circle me-3"
                                    src="{{ asset('/assets/images/user/4.jpg') }}" alt="">
                                <div class="media-body"><span>Ain Chavez</span>
                                    <p class="f-12 light-font">Lorem Ipsum is simply dummy...</p>
                                </div>
                                <p class="f-12">32 mins ago</p>
                            </div>
                        </li>
                        <li>
                            <div class="media"><img class="img-fluid rounded-circle me-3"
                                    src="{{ asset('/assets/images/user/4.jpg') }}" alt="">
                                <div class="media-body"><span>Erica Hughes</span>
                                    <p class="f-12 light-font">Lorem Ipsum is simply dummy...</p>
                                </div>
                                <p class="f-12">58 mins ago</p>
                            </div>
                        </li>
                        <li>
                            <div class="media"><img class="img-fluid rounded-circle me-3"
                                    src="{{ asset('/assets/images/user/4.jpg') }}" alt="">
                                <div class="media-body"><span>Kori Thomas</span>
                                    <p class="f-12 light-font">Lorem Ipsum is simply dummy...</p>
                                </div>
                                <p class="f-12">1 hr ago</p>
                            </div>
                        </li>
                        <li class="text-center"> <a class="f-w-700" href="javascript:void(0)">See All </a></li> --}}
                    </ul>
                </li>
                <li class="onhover-dropdown p-0">
                    <button class="btn btn-primary-light text-wrap" type="button">
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i data-feather="log-out"></i>LogOut
                        </a>
                    </button>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
        <div class="d-lg-none mobile-toggle pull-right w-auto"><i data-feather="more-horizontal"></i></div>
    </div>
</div>
<!-- Page Header Ends-->
