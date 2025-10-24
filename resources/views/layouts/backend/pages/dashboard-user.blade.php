@extends('layouts.backend.base')

@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/owlcarousel.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/prism.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/whether-icon.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/calendar.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatables/buttons.server-side.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/jszip.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/buttons.colVis.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/pdfmake.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/vfs_fonts.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/dataTables.autoFill.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/dataTables.select.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/buttons.html5.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/buttons.print.min.js') }}"></script>
<script src="{{ asset('/assets/js/prism/prism.min.js') }}"></script>
<script src="{{ asset('/assets/js/clipboard/clipboard.min.js') }}"></script>
<script src="{{ asset('/assets/js/counter/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('/assets/js/counter/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('/assets/js/counter/counter-custom.js') }}"></script>
<script src="{{ asset('/assets/js/custom-card/custom-card.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
<script src="{{ asset('/assets/js/owlcarousel/owl.carousel.js') }}"></script>
<script src="{{ asset('/assets/js/general-widget.js') }}"></script>
<script src="{{ asset('/assets/js/height-equal.js') }}"></script>
<script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('/assets/js/calendar/tui-code-snippet.min.js') }}"></script>
<script src="{{ asset('/assets/js/calendar/tui-time-picker.min.js') }}"></script>
<script src="{{ asset('/assets/js/calendar/tui-date-picker.min.js') }}"></script>
<script src="{{ asset('/assets/js/calendar/tui-calendar.js') }}"></script>
<script src="{{ asset('/assets/js/calendar/moment.min.js') }}"></script>
<script type="text/javascript">
    jQuery( document ).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let bulan_id = $('#tanggal_log').val();
        let table = $('#jadwal').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            bFilter: true,
            bInfo: true,
            ajax:
            {
                url : "{{ route('dashboard.jadwal') }}",
                type: "GET",
                data: function(d){
                    d.bulan_id = bulan_id;
                    return d
                }
            },
            buttons: [
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Absen',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Absen',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Absen',
                    titleAttr: 'Cetak Print',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'colvis',
                    className: '',
                    text: '<i class="fa fa-eye"></i>',
                },
                'reload',
            ],
            lengthMenu: [
                [7, 14, 31, -1],
                [7, 14, 31, "All"]
            ], // Ini Option supaya semua
            language: {
                processing: "<img src={{asset('/assets/images/dashboard/tree.gif')}}><br> Loading ..."
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'nama',
                    name: 'nama'
                },
                {
                    data: 'tanggal',
                    name: 'tanggal'
                },
                {
                    data: 'masuk',
                    name: 'masuk'
                },
                {
                    data: 'pulang',
                    name: 'pulang'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function (data, type, row) {
                        if (row.status == 0) {
                            return '<span class="badge badge-danger"> A </span>';
                        }else if(row.status == 1) {
                            return '<span class="badge badge-primary"> OK </span>';
                        }else if(row.status == 2) {
                            return '<span class="badge badge-warning"> CHK </span>';
                        }else if(row.status == 3) {
                            return '<span class="badge badge-info"> LBR </span>';
                        }else if(row.status == 4) {
                            return '<span class="badge badge-primary"> S </span>';
                        }else if(row.status == 5) {
                            return '<span class="badge badge-warning"> I </span>';
                        }else if(row.status == 6) {
                            return '<span class="badge badge-primary"> CK </span>';
                        }else if(row.status == 7) {
                            return '<span class="badge badge-primary"> CT </span>';
                        }else if(row.status == 8) {
                            return '<span class="badge badge-primary"> LIBUR P </span>';
                        }else if(row.status == 9) {
                            return '<span class="badge badge-danger"> DT </span>';
                        }else if(row.status == 10) {
                            return '<span class="badge badge-danger"> PC </span>';
                        }else if(row.status == 11) {
                            return '<span class="badge badge-warning"> OD </span>';
                        }else{
                            return '<span class="badge badge-danger"> NCK </span>';
                        }
                    }
                },
            ],
            "initComplete": function(){
                $("#jadwal").show();
            },
            order: [0, 'asc'],
        });

        $("#tanggal_log").datepicker( {
            dateFormat: "mm-yyyy",
            view: 'months', 
            minView: 'months',
            toggleSelected: false,
        });

        $('#tanggal_log').on('focusout', function(selected) {
            bulan_id = $('#tanggal_log').val();
            $('#jadwal').DataTable().ajax.reload()
        });
    });

</script>
<script type="text/javascript">
    jQuery( document ).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        let bulan_id = $('#tanggal_log_2').val();
        let employee_id = $('#employee_id').val();
        let table = $('#jadwal_admin').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            bFilter: true,
            bInfo: true,
            ajax:
            {
                url : "{{ route('dashboard.jadwaladmin') }}",
                type: "GET",
                data: function(d){
                    d.bulan_id = bulan_id;
                    d.employee_id = employee_id;
                    return d
                }
            },
            buttons: [
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Absen',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Absen',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Absen',
                    titleAttr: 'Cetak Print',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'colvis',
                    className: '',
                    text: '<i class="fa fa-eye"></i>',
                },
                'reload',
            ],
            lengthMenu: [
                [7, 14, 31, -1],
                [7, 14, 31, "All"]
            ], // Ini Option supaya semua
            language: {
                processing: "<img src={{asset('/assets/images/dashboard/tree.gif')}}><br> Loading ..."
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'nama',
                    name: 'nama'
                },
                {
                    data: 'tanggal',
                    name: 'tanggal'
                },
                {
                    data: 'masuk',
                    name: 'masuk'
                },
                {
                    data: 'pulang',
                    name: 'pulang'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function (data, type, row) {
                        if (row.status == 0) {
                            return '<span class="badge badge-danger"> A </span>';
                        }else if(row.status == 1) {
                            return '<span class="badge badge-primary"> OK </span>';
                        }else if(row.status == 2) {
                            return '<span class="badge badge-warning"> CHK </span>';
                        }else if(row.status == 3) {
                            return '<span class="badge badge-info"> LBR </span>';
                        }else if(row.status == 4) {
                            return '<span class="badge badge-primary"> S </span>';
                        }else if(row.status == 5) {
                            return '<span class="badge badge-warning"> I </span>';
                        }else if(row.status == 6) {
                            return '<span class="badge badge-primary"> CK </span>';
                        }else if(row.status == 7) {
                            return '<span class="badge badge-primary"> CT </span>';
                        }else if(row.status == 8) {
                            return '<span class="badge badge-primary"> LIBUR P </span>';
                        }else if(row.status == 9) {
                            return '<span class="badge badge-danger"> DT </span>';
                        }else if(row.status == 10) {
                            return '<span class="badge badge-danger"> PC </span>';
                        }else if(row.status == 11) {
                            return '<span class="badge badge-warning"> OD </span>';
                        }else{
                            return '<span class="badge badge-danger"> NCK </span>';
                        }
                    }
                },
            ],
            "initComplete": function(){
                $("#jadwal_admin").show();
            },
            order: [0, 'asc'],
        });

        $("#tanggal_log_2").datepicker( {
            dateFormat: "mm-yyyy",
            view: 'months', 
            minView: 'months',
            toggleSelected: false,
        });

        $('#tanggal_log_2').on('focusout', function(selected) {
            bulan_id = $('#tanggal_log_2').val();
            $('#jadwal_admin').DataTable().ajax.reload()
        });

        $('#employee_id').on('change', function(selected) {
            employee_id = $('#employee_id').val();
            $('#jadwal_admin').DataTable().ajax.reload()
        });
    });

</script>
@endpush

@section('isi')
<!-- Container-fluid starts-->
<div class="container-fluid general-widget">
    <div class="row">
        {{-- User Profile --}}
        <div class="col-xl-12 col-md-12 box-col-12 des-xl-100">
            <div class="card profile-greeting">
                <div class="card-header">
                    <div class="header-top">
                        <div class="setting-list bg-primary position-unset">
                        </div>
                    </div>
                </div>
                <div class="card-body text-center p-t-0">
                    <h3 class="font-light">Wellcome Back, <br>{{ auth()->user()->name }} !!</h3>
                    <p>Welcome to the {{ $data[33]->value }} Family ! we are glad that you are here. we will be happy to
                        help you grow.</p>
                </div>
                <div class="confetti">
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                    <div class="confetti-piece"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 xl-60 box-col-12">
            <div class="card">
                <div class="cal-date-widget card-body">
                    <div class="row">
                        <div class="col-xl-6 col-xs-12 col-md-6 col-sm-6">
                            <div class="cal-info text-center">
                                <div>
                                    <h2>{{ date("d") }}</h2>
                                    <div class="d-inline-block"><span class="b-r-dark pe-3">{{ date("M") }}</span><span
                                            class="ps-3">{{ date("Y") }}</span></div>
                                    <p class="f-16">There is no achievment, without any hardwork</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-xs-12 col-md-6 col-sm-6">
                            <div class="cal-datepicker">
                                <div class="datepicker-here float-sm-end" data-language="{{ str_replace('_', '-', app()->getLocale()) }}"> </div>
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
                            <clipPath id="moonCloudFillClipfill11">
                                <path
                                    d="M0,0v100h100V0H0z M60.943,46.641c-4.418,0-7.999-3.582-7.999-7.999c0-3.803,2.655-6.979,6.211-7.792c0.903,4.854,4.726,8.676,9.579,9.58C67.922,43.986,64.745,46.641,60.943,46.641z">
                                </path>
                            </clipPath>
                            <clipPath id="cloudFillClipfill19">
                                <path
                                    d="M15,15v70h70V15H15z M59.943,61.639c-3.02,0-12.381,0-15.999,0c-6.626,0-11.998-5.371-11.998-11.998c0-6.627,5.372-11.999,11.998-11.999c5.691,0,10.434,3.974,11.665,9.29c1.252-0.81,2.733-1.291,4.334-1.291c4.418,0,8,3.582,8,8C67.943,58.057,64.361,61.639,59.943,61.639z">
                                </path>
                            </clipPath>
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
                            <li class="hour" id="hour" style="transform: rotate(263deg);"></li>
                            <li class="min" id="min" style="transform: rotate(276deg);"></li>
                            <li class="sec" id="sec" style="transform: rotate(186deg);"></li>
                        </ul>
                        <div class="date f-24 mb-2" id="date"><span id="monthDay"></span><span
                                id="year">,&nbsp;</span><span id="time"></span></div>
                        <div>
                            <p class="m-0 f-14 text-light">@if(isset($location->cityName)) {{ $location->cityName }}
                                @else Pasuruan @endif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-12 xl-100 box-col-12">
            <div class="card">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h5>Your Attandance Log</h5>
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
                <div class="col-sm-6 col-md-3">
                    <div class="ml-3 mt-5">
                        <label class="form-label">Month</label>
                        <input name="tanggal_log" id="tanggal_log" autocomplete="off" class="datepicker-here form-control digits" type="text"
                            data-language="id" data-date-format="mm-yyyy" data-min-view="months" data-view="months" placeholder="Month Selection" value="{{ old('tanggal') ?? $date_start }}"
                            required>
                        <div class="invalid-tooltip" style="top: 0">Jadwal required</div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="jadwal">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Masuk</th>
                                    <th scope="col">Pulang</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="code-box-copy">
                        <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#products-cart"
                            title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                    </div>
                </div>
            </div>
        </div>

        @can('view adminjadwal')
        <div class="col-xl-12 xl-100 box-col-12">
            <div class="card">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h5>Your Attandance Group</h5>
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
                    <div class="row">
                        <div class="col-sm-4 col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Month</label>
                                <input name="tanggal_log_2" id="tanggal_log_2" autocomplete="off" class="datepicker-here form-control digits" type="text"
                                    data-language="id" data-date-format="mm-yyyy" data-min-view="months" data-view="months" placeholder="Month Selection" value="{{ old('tanggal') ?? $date_start }}"
                                    required>
                                <div class="invalid-tooltip" style="top: 0">Jadwal required</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Nama Karyawan</label>
                                <select name="employee_id" id="employee_id" class="form-control js-example-basic-single"
                                    required>
                                    @foreach ($employee as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->username->name }} - {{ $item->divisi->nama_divisions }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Nama required</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="jadwal_admin">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Masuk</th>
                                    <th scope="col">Pulang</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="code-box-copy">
                        <button class="code-box-copy__btn btn-clipboard" data-clipboard-target="#products-cart"
                            title="Copy"><i class="icofont icofont-copy-alt"></i></button>
                    </div>
                </div>
            </div>
        </div>
        @endcan
    </div>
</div>
<!-- Container-fluid Ends-->
@endsection
