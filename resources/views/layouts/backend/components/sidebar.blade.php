<!-- Page Sidebar Start-->
<header class="main-nav close_icon">
    <div class="sidebar-user text-center">
        <a class="setting-primary" href="{{ route('profile.index') }}">
            <i data-feather="settings"></i>
        </a>
        <img class="img-90 rounded-circle" src="{{ asset($profile[0]->avatar) }}" width="auto" height="auto" alt="pic_profile">
        <div class="badge-bottom"><span class="badge badge-primary">
                {{ $profile[0]->status }}
            </span></div>
            <a href="{{ route($data[37]->value) }}">
                <h6 class="mt-3 f-14 f-w-600">
                    {{ auth()->user()->name }}
                </h6>
            </a>
        
            @if($dept != null)
                <p class="mb-0 font-roboto">{{ $dept->nama_department }} - {{ $dept->nik }}</p>
            @endif
            
        {{-- <ul>
            <li><span><span class="counter">19.8</span>k</span>
                <p>Follow</p>
            </li>
            <li><span>2 year</span>
                <p>Experince</p>
            </li>
            <li><span><span class="counter">95.2</span>k</span>
                <p>Follower </p>
            </li>
        </ul> --}}
    </div>
    <nav>
        <div class="main-navbar">
            <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
            <div id="mainnav">
                <ul class="nav-menu custom-scrollbar">
                    <li class="back-btn">
                        <div class="mobile-back text-end"><span>Back</span><i class="fa fa-angle-right ps-2"
                                aria-hidden="true"></i></div>
                    </li>

                    {{-- Dashboard --}}
                    @can('show dashboard')

                    <li class="sidebar-main-title">
                        <div>
                            <h6>General </h6>
                        </div>
                    </li>
                    <li class="dropdown"><a class="nav-link menu-title active" href="{{ route('dashboard') }}"><i
                                data-feather="home"></i><span>Dashboard</span></a>
                    </li>
                    @endcan

                    {{-- Employee  --}}
                    @can('show hrd')
                        <li class="sidebar-main-title">
                            <div>
                                <h6>HRD </h6>
                            </div>
                        </li>

                            {{-- Att Menu --}}
                            @can('menu att')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="calendar"></i><span>Att & Schedule</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu log')
                                    <li><a href="{{ route('log.index') }}">Log Attandance</a></li>
                                    @endcan

                                    @can('submenu uploadlog')
                                    <li><a href="{{ route('file.index') }}">Upload Log Att</a></li>
                                    @endcan

                                    @can('submenu working')
                                    <li><a href="{{ route('working.index') }}">Calender Year</a></li>
                                    @endcan

                                    @can('submenu empsch')
                                    <li><a href="{{ route('working.empindex') }}">Calender Employee</a></li>
                                    @endcan

                                </ul>
                            </li>
                            @endcan

                            {{-- Employee Menu --}}
                            @can('menu employee')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="user"></i><span>Employee</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu employee')
                                    <li><a href="{{ route('employee.index') }}">Employee</a></li>
                                    @endcan

                                    @can('submenu contract')
                                    <li><a href="{{ route('contract.all') }}">Employee Contract</a></li>
                                    @endcan

                                    @can('submenu benefit')
                                    <li><a href="{{ route('benefit.index') }}">Employee Benefit</a></li>
                                    @endcan

                                    @can('submenu benefitupload')
                                    <li><a href="{{ route('benefit.upload') }}">Employee Benefit Upload </a></li>
                                    @endcan

                                    @can('submenu shift')
                                    <li><a href="{{ route('shift.index') }}">Employee Shift</a></li>
                                    @endcan

                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Department --}}
                            @can('menu department')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="users"></i><span>Departement</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu departments')
                                    <li><a href="{{ route('department.index') }}">Departement</a></li>
                                    @endcan

                                    @can('submenu division')
                                    <li><a href="{{ route('division.index') }}">Division</a></li>
                                    @endcan

                                    @can('submenu section')
                                    <li><a href="{{ route('section.index') }}">Section</a></li>
                                    @endcan

                                    @can('submenu position')
                                    <li><a href="{{ route('jabatan.index') }}">Positions</a></li>
                                    @endcan

                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Payroll --}}
                            @can('menu payroll')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="dollar-sign"></i><span>Payroll & Loan</span></a>
                                <ul class="nav-submenu menu-content">

                                    @can('submenu payrollperiod')
                                    <li><a href="{{ route('period.index') }}">Payroll Period</a></li>
                                    @endcan

                                    @can('submenu payroll')
                                    <li><a href="{{ route('payroll.index') }}">Payroll Slip</a></li>
                                    @endcan

                                    @can('submenu manual')
                                    <li><a href="{{ route('manual.index') }}">Manual Deduction & Benefit</a></li>
                                    @endcan

                                    @can('submenu loan')
                                    <li><a href="{{ route('loan.index') }}">Loan</a></li>
                                    @endcan

                                    @can('submenu bank')
                                    <li><a href="{{ route('bank.index') }}">Bank Option</a></li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Training --}}
                            @can('menu training')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="award"></i><span>Award & Training</span></a>
                                <ul class="nav-submenu menu-content">

                                    @can('submenu traincategory')
                                    <li><a href="{{ route('cat.index') }}">Training Category</a></li>
                                    @endcan

                                    @can('submenu training')
                                    <li><a href="{{ route('training.index') }}">Training</a></li>
                                    @endcan

                                    @can('submenu employeetrain')
                                    <li><a href="{{ route('employee.trainemp') }}">Employee Training</a></li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Recruitment --}}
                            @can('menu recruitment')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="thumbs-up"></i><span>Recruitment</span></a>
                                <ul class="nav-submenu menu-content">

                                    @can('submenu candidate')
                                    <li><a href="{{ route('recruit.index') }}">Jobs Requirement</a></li>
                                    @endcan

                                    @can('submenu recruitment')
                                    <li><a href="{{ route('recruit.index') }}">Recruit Progress</a></li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Accident --}}
                            @can('menu accident')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="archive"></i><span>Accident & Incident</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu accident')
                                    <li><a href="{{ route('accident.index') }}">Accident</a></li>
                                    @endcan

                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Ticket dan Support --}}
                            @can('menu spl')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="check-square"></i><span>SPL & Ticket</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu spl')
                                    <li><a href="{{ route('spl.index') }}">SPL</a></li>
                                    @endcan

                                    @can('submenu splall')
                                    <li><a href="{{ route('spl.splall') }}">SPL All</a></li>
                                    @endcan

                                    @can('submenu ticket')
                                    <li><a href="#">Ticket Support</a></li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Cost Center --}}
                            @can('menu cost')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="shield"></i><span>Cost & Asset</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu costcenter')
                                    <li><a href="{{ route('costcenter.index') }}">Cost Center</a></li>
                                    @endcan

                                    @can('submenu budget')
                                    <li><a href="{{ route('budget.index') }}">Budget</a></li>
                                    @endcan

                                </ul>
                            </li>
                            @endcan


                            {{-- Menu Information --}}
                            @can('menu information')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="monitor"></i><span>Information Pages</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu information')
                                    <li><a href="{{ route('post.index') }}">Post</a></li>
                                    @endcan

                                </ul>
                            </li>
                            @endcan

                            {{-- Menu Report --}}
                            @can('menu report')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="clipboard"></i><span>Report</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu empreport')
                                    <li><a href="{{ route('schedule.index') }}">Employee Report</a></li>
                                    @endcan

                                    @can('submenu reportdivision')
                                    <li><a href="{{ route('reportdivision.index') }}">Overhead Report</a></li>
                                    @endcan

                                    @can('submenu payslipreport')
                                    <li><a href="{{ route('report.index') }}">Payroll Report</a></li>
                                    @endcan

                                </ul>
                                
                            </li>
                            @endcan

                    @endcan

                    @can('show setting')
                    {{-- Settings --}}
                        <li class="sidebar-main-title">
                            <div>
                                <h6>Settings</h6>
                            </div>
                        </li>
                            @can('menu settingrole')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="unlock"></i><span>Role & Permissions</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu roles')
                                    <li><a href="{{ route('roles.index') }}">Role</a></li>
                                    @endcan

                                    @can('submenu permission')
                                    <li><a href="{{ route('permission.index') }}">Permission</a></li>
                                    @endcan

                                    @can('submenu assign')
                                    <li><a href="{{ route('assign.index') }}">Assign Permission</a></li>
                                    @endcan

                                    @can('submenu userpermission')
                                    <li><a href="{{ route('userrole.index') }}">User Permission Role</a></li>
                                    @endcan

                                </ul>
                            </li>
                            @endcan

                            @can('menu setting')
                            <li class="dropdown"><a class="nav-link menu-title" href="javascript:void(0)"><i
                                        data-feather="user-check"></i><span>User Access & Setting</span></a>
                                <ul class="nav-submenu menu-content">
                                    @can('submenu useraccess')
                                    <li><a href="{{ route('useraccess.index') }}">User Access</a></li>
                                    @endcan

                                    @can('submenu websetting')
                                    <li><a href="{{ route('websetting.index') }}">Web Setting</a></li>
                                    @endcan

                                    @can('submenu finger')
                                    <li><a href="{{ route('finger.index') }}">Finger Setting</a></li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan


                    @endcan

                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </div>
    </nav>
</header>
<!-- Page Sidebar Ends-->
