@extends('layouts.backend.base')

@section('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/owlcarousel.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/prism.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/whether-icon.css') }}">
@endsection

@push('script')
    <script src="{{ asset('/assets/js/clipboard/clipboard.min.js') }}"></script>
    <script src="{{ asset('/assets/js/counter/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('/assets/js/counter/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('/assets/js/counter/counter-custom.js') }}"></script>
    <script src="{{ asset('/assets/js/custom-card/custom-card.js') }}"></script>
    <script src="{{ asset('/assets/js/chart/chartjs/chart.min.js') }}"></script>
    <script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
    <script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
    <script src="{{ asset('/assets/js/owlcarousel/owl.carousel.js') }}"></script>
    <script src="{{ asset('/assets/js/general-widget.js') }}"></script>
    <script src="{{ asset('/assets/js/height-equal.js') }}"></script>
    <script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
    <script language="JavaScript">
        // $(document).ready(function () {
        //     $.ajax({
        //         url: "{{ route('dashboard.listtrain') }}",
        //         method: "GET",
        //         success: function (data) {
        //             // console.log(data);
        //             var label = [];
        //             var value = [];
        //             for (var i in data) {
        //                 label.push(data[i].nama_department);
        //                 value.push(data[i].hours);
        //             }
        //             var ctx = document.getElementById('train').getContext('2d');
        //             var chart = new Chart(ctx, {
        //                 type: 'bar',
        //                 data: {
        //                     labels: label,
        //                     datasets: [{
        //                         label: 'Indeks Training Per Tahun Per Department',
        //                         backgroundColor: 'rgb(64, 150, 59)',
        //                         borderColor: 'rgb(255, 255, 255)',
        //                         data: value
        //                     }]
        //                 },
        //                 options: {}
        //             });
        //         }
        //     });
        // });
    </script>
    <script language="JavaScript">
        $(document).ready(function() {
            $.ajax({
                url: "{{ route('dashboard.listgen') }}",
                method: "GET",
                success: function(data) {
                    var label = [];
                    var value = [];
                    for (var i in data) {
                        label.push(data[i].label);
                        value.push(data[i].jumlah);
                    }
                    var ctx = document.getElementById('gen').getContext('2d');
                    var chart = new Chart(ctx, {
                        type: 'doughnut',
                        data: {
                            labels: label,
                            datasets: [{
                                data: value,
                                backgroundColor: [
                                    'rgb(253, 148, 17)',
                                    'rgb(64, 150, 59)',
                                    'rgb(3, 38, 104)',
                                ],
                                hoverOffset: 20
                            }]
                        },
                        options: {

                        }
                    });
                }
            });
        });
    </script>
@endpush

@section('isi')
    <!-- Container-fluid starts-->
    <div class="container-fluid general-widget">
        <div class="row">

            <div class="col-sm-6 col-xl-3 col-lg-6">
                <div class="card o-hidden border-0">
                    <div class="bg-primary b-r-4 card-body">
                        <div class="media static-top-widget">
                            <div class="align-self-center text-center"><i data-feather="user-plus"></i></div>
                            <div class="media-body"><span class="m-0">Employee</span>
                                <h4 class="mb-0 counter">{{ $jml_pgw->is_active }}</h4><i class="icon-bg"
                                    data-feather="user-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-lg-6">
                <div class="card o-hidden border-0">
                    <div class="bg-warning b-r-4 card-body">
                        <div class="media static-top-widget">
                            <div class="align-self-center text-center"><i data-feather="shopping-bag"></i></div>
                            <div class="media-body"><span class="m-0">Department</span>
                                <h4 class="mb-0 counter">{{ $jml_dept->is_active }}</h4><i class="icon-bg"
                                    data-feather="shopping-bag"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-lg-6">
                <div class="card o-hidden border-0">
                    <div class="bg-danger b-r-4 card-body">
                        <div class="media static-top-widget">
                            <div class="align-self-center text-center"><i data-feather="message-circle"></i></div>
                            <div class="media-body"><span class="m-0">Train Active</span>
                                <h4 class="mb-0 counter">{{ $train_active->is_active }}</h4><i class="icon-bg"
                                    data-feather="message-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3 col-lg-6">
                <div class="card o-hidden border-0">
                    <div class="bg-success b-r-4 card-body">
                        <div class="media static-top-widget">
                            <div class="align-self-center text-center"><i data-feather="user-plus"></i></div>
                            <div class="media-body"><span class="m-0">Train Done</span>
                                <h4 class="mb-0 counter">{{ $train_done->is_active }}</h4><i class="icon-bg"
                                    data-feather="user-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- @can('dashboard training')
                <div class="col-sm-9 col-xl-9">
                    <div class="card">
                        <div class="card-header pb-0">
                            <h5>Training Per Year</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="train" height="50px;" class="plot"></canvas>
                        </div>
                    </div>
                </div>
            @endcan --}}

            <div class="col-xl-5 box-col-12">
                <div class="card employee-status">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h5>New Employee / Kontrak New</h5>
                        <div class="setting-list">
                            <ul class="list-unstyled setting-option">
                                <li>
                                    <div class="setting-primary"><i class="icon-settings"></i></div>
                                </li>
                                <li><i class="view-html fa fa-code font-primary"></i></li>
                                <li><i class="icofont icofont-maximize full-card font-primary"></i></li>
                                <li><i class="icofont icofont-minus minimize-card font-primary"></i></li>
                                <li><i class="icofont icofont-refresh reload-card font-primary"></i></li>
                                <li><i class="icofont icofont-error close-card font-primary"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">NIK</th>
                                        <th scope="col">Department</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($nem_employee as $index => $emp)
                                        <tr>
                                            <td>{{ $emp->name }}</td>
                                            <td>{{ $emp->nik }}</td>
                                            <td>{{ $emp->nama_department }}</td>
                                            <td><img src='assets/images/user/default.jpg' height="50" align="center"
                                                    valign="middle" style="border-radius:50%; text-align:center;" /></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="code-box-copy">
                            <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#emplotee-status"
                                title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 box-col-12">
                <div class="card employee-status">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h5>End Contract Soon</h5>
                        <div class="setting-list">
                            <ul class="list-unstyled setting-option">
                                <li>
                                    <div class="setting-primary"><i class="icon-settings"></i></div>
                                </li>
                                <li><i class="view-html fa fa-code font-primary"></i></li>
                                <li><i class="icofont icofont-maximize full-card font-primary"></i></li>
                                <li><i class="icofont icofont-minus minimize-card font-primary"></i></li>
                                <li><i class="icofont icofont-refresh reload-card font-primary"></i></li>
                                <li><i class="icofont icofont-error close-card font-primary"></i></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">Department</th>
                                        <th scope="col">End Contract</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contract_end as $index => $role)
                                        <tr>
                                            <td>{{ $role->name }}</td>
                                            <td>{{ $role->nama_department }}</td>
                                            <td>
                                                <div class="span badge rounded-pill pill-badge-primary">
                                                    {{ Carbon\Carbon::parse($role->end_contract)->format('d/M/Y') }}</div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="code-box-copy">
                            <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#emplotee-status"
                                title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                        </div>
                    </div>
                </div>
            </div>

            @can('dashboard contract')
                <div class="col-sm-3 col-xl-3">
                    <div class="card">
                        <div class="card-header pb-0">
                            <h5>Employee Percentage</h5>
                        </div>
                        <div class="setting-list">
                            <ul class="list-unstyled setting-option">
                                <li>
                                    <div class="setting-primary"><i class="icon-settings"></i></div>
                                </li>
                                <li><i class="view-html fa fa-code font-primary"></i></li>
                                <li><i class="icofont icofont-maximize full-card font-primary"></i></li>
                                <li><i class="icofont icofont-minus minimize-card font-primary"></i></li>
                                <li><i class="icofont icofont-refresh reload-card font-primary"></i></li>
                                <li><i class="icofont icofont-error close-card font-primary"></i></li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <div class="pie-chart-container">
                                    <canvas id="gen" height="50px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="col-xl-6 xl-60 box-col-12">
                <div class="card">
                    <div class="cal-date-widget card-body">
                        <div class="row">
                            <div class="col-xl-6 col-xs-12 col-md-6 col-sm-6">
                                <div class="cal-info text-center">
                                    <div>
                                        <h2>{{ date('d') }}</h2>
                                        <div class="d-inline-block"><span
                                                class="b-r-dark pe-3">{{ date('M') }}</span><span
                                                class="ps-3">{{ date('Y') }}</span></div>
                                        <p class="f-16">There is no gain without, any pain</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-xs-12 col-md-6 col-sm-6">
                                <div class="cal-datepicker">
                                    <div class="datepicker-here float-sm-end"
                                        data-language="{{ str_replace('_', '-', app()->getLocale()) }}"> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 xl-40 box-col-12">
                <div class="card">
                    <div class="mobile-clock-widget">
                        <div class="bg-svg">
                            <svg class="climacon climacon_cloudLightningMoon" id="cloudLightningMoon" version="1.1"
                                viewBox="15 15 70 70">
                                <clippath id="moonCloudFillClipfill11">
                                    <path
                                        d="M0,0v100h100V0H0z M60.943,46.641c-4.418,0-7.999-3.582-7.999-7.999c0-3.803,2.655-6.979,6.211-7.792c0.903,4.854,4.726,8.676,9.579,9.58C67.922,43.986,64.745,46.641,60.943,46.641z">
                                    </path>
                                </clippath>
                                <clippath id="cloudFillClipfill19">
                                    <path
                                        d="M15,15v70h70V15H15z M59.943,61.639c-3.02,0-12.381,0-15.999,0c-6.626,0-11.998-5.371-11.998-11.998c0-6.627,5.372-11.999,11.998-11.999c5.691,0,10.434,3.974,11.665,9.29c1.252-0.81,2.733-1.291,4.334-1.291c4.418,0,8,3.582,8,8C67.943,58.057,64.361,61.639,59.943,61.639z">
                                    </path>
                                </clippath>
                                <g class="climacon_iconWrap climacon_iconWrap-cloudLightningMoon">
                                    <g clip-path="url(#cloudFillClip)">
                                        <g class="climacon_wrapperComponent climacon_wrapperComponent-moon climacon_componentWrap-moon_cloud"
                                            clip-path="url(#moonCloudFillClip)">
                                            <path
                                                class="climacon_component climacon_component-stroke climacon_component-stroke_sunBody"
                                                d="M61.023,50.641c-6.627,0-11.999-5.372-11.999-11.998c0-6.627,5.372-11.999,11.999-11.999c0.755,0,1.491,0.078,2.207,0.212c-0.132,0.576-0.208,1.173-0.208,1.788c0,4.418,3.582,7.999,8,7.999c0.614,0,1.212-0.076,1.788-0.208c0.133,0.717,0.211,1.452,0.211,2.208C73.021,45.269,67.649,50.641,61.023,50.641z">
                                            </path>
                                        </g>
                                    </g>
                                    <g class="climacon_wrapperComponent climacon_wrapperComponent-lightning">
                                        <polygon
                                            class="climacon_component climacon_component-stroke climacon_component-stroke_lightning"
                                            points="48.001,51.641 57.999,51.641 52,61.641 58.999,61.641 46.001,77.639 49.601,65.641 43.001,65.641 ">
                                        </polygon>
                                    </g>
                                    <g class="climacon_wrapperComponent climacon_wrapperComponent-cloud">
                                        <path
                                            class="climacon_component climacon_component-stroke climacon_component-stroke_cloud"
                                            d="M59.999,65.641c-0.28,0-0.649,0-1.062,0l3.584-4.412c3.182-1.057,5.478-4.053,5.478-7.588c0-4.417-3.581-7.998-7.999-7.998c-1.602,0-3.083,0.48-4.333,1.29c-1.231-5.316-5.974-9.29-11.665-9.29c-6.626,0-11.998,5.372-11.998,12c0,5.446,3.632,10.039,8.604,11.503l-1.349,3.777c-6.52-2.021-11.255-8.098-11.255-15.282c0-8.835,7.163-15.999,15.998-15.999c6.004,0,11.229,3.312,13.965,8.204c0.664-0.114,1.338-0.205,2.033-0.205c6.627,0,11.999,5.371,11.999,11.999C71.999,60.268,66.626,65.641,59.999,65.641z">
                                        </path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <div>
                            <ul class="clock" id="clock">
                                <li class="hour" id="hour"></li>
                                <li class="min" id="min"></li>
                                <li class="sec" id="sec"></li>
                            </ul>
                            <div class="date f-24 mb-2" id="date"><span id="monthDay"></span><span
                                    id="year">, </span></div>
                            <div>
                                <p class="m-0 f-14 text-light">
                                    @if (isset($location->cityName))
                                        {{ $location->cityName }}
                                    @else
                                        Pasuruan
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Container-fluid Ends-->
@endsection
