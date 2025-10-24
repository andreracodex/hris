@extends('layouts.backend.base')
@section('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/calendar.css') }}">
@endsection
@push('script')
    <!-- Plugins JS start-->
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
    <script src="{{ asset('/assets/js/datatable/datatable-extension/jquery.tabledit.min.js') }}"></script>
    <script src="{{ asset('/assets/js/calendar/tui-code-snippet.min.js') }}"></script>
    <script src="{{ asset('/assets/js/calendar/tui-time-picker.min.js') }}"></script>
    <script src="{{ asset('/assets/js/calendar/tui-date-picker.min.js') }}"></script>
    <script src="{{ asset('/assets/js/calendar/tui-calendar.js') }}"></script>
    <script src="{{ asset('/assets/js/calendar/moment.min.js') }}"></script>
    <script>
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var table = $('#calendar_year').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: "{{ route('working.calender') }}",
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data Pegawai',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Pegawai',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Pegawai',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Pegawai',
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
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ], // Ini Option supaya semua
            language: {
                processing: "<img src={{asset('/assets/images/dashboard/tree.gif')}}><br> Loading ..."
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                },
                {
                    data: 'head',
                    name: 'head'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function (data, type, row) {
                        if (row.status == 0) {
                            return '<span class="badge badge-danger"> Minggu / Libur Nasional </span>';
                        }else if(row.status == 2){
                            return '<span class="badge badge-primary"> Hari Kerja </span>';
                        }else{
                            return '<span class="badge badge-info"> Hari Event </span>';
                        }
                    }
                },
                {
                    data: 'kalender_date',
                    name: 'kalender_date'
                },
                @can('edit calender') 
                {
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                }
                @endcan
            ],
        });
    });


    var cal = new tui.Calendar('#calendar_new', {
        defaultView: 'month', // monthly view option
        template: templates,
        useCreationPopup: false,
        useDetailPopup: true,
        usageStatistics: false,
        month: {
            daynames: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            startDayOfWeek: 0,
            narrowWeekend: false
        },
    });

    // event handlers edit form
    cal.on('beforeCreateSchedule', function(event) {
        var startTime = event.start;
        var endTime = event.end;
        var isAllDay = event.isAllDay;
        var guide = event.guide;
        var triggerEventName = event.triggerEventName;
        var schedule;

        if (triggerEventName === 'mouseup') {

            // disini popup
            console.log(event);
            // window.location.href = '{{ route('working.edit', 'working') }}'';

            // open writing simple schedule popup
            schedule = {

            };
        } else if (triggerEventName === 'dblclick') {
            // open writing detail schedule popup
            schedule = {

            };
        }

        // cal.createSchedules([schedule]);
    });

    // set date cureent
    var currentDate = moment([cal.getDate().getFullYear(), cal.getDate().getMonth(), cal.getDate().getDate()]);
    var date_month = currentDate.format('MMMM YYYY');

    var renderRange = document.getElementById('renderRange');
    var options = cal.getOptions();
    var viewName = cal.getViewName();

    var html = [];
    if (viewName === 'month' &&
        (!options.month.visibleWeeksCount || options.month.visibleWeeksCount > 4)) {
        html.push(date_month);
    } else {
        html.push(moment(cal.getDateRangeStart().getTime()).format('YYYY.MM.DD'));
        html.push(' ~ ');
        html.push(moment(cal.getDateRangeEnd().getTime()).format(' MM.DD'));
    }
    renderRange.innerHTML = html.join('');

    // move previous month
    $("#move-prev").click(function () {
        var val = 1;
        if (val === -1) {
            cal.prev();
        } else if (val === 1) {
            cal.next();
        }
        var currentDate = moment([cal.getDate().getFullYear(), cal.getDate().getMonth(), cal.getDate().getDate()]);
        var date_month = currentDate.format('MMMM YYYY');

        var renderRange = document.getElementById('renderRange');
        var options = cal.getOptions();
        var viewName = cal.getViewName();

        var html = [];
        if (viewName === 'month' &&
            (!options.month.visibleWeeksCount || options.month.visibleWeeksCount > 4)) {
            html.push(date_month);
        } else {
            html.push(moment(cal.getDateRangeStart().getTime()).format('YYYY.MM.DD'));
            html.push(' ~ ');
            html.push(moment(cal.getDateRangeEnd().getTime()).format(' MM.DD'));
        }
        renderRange.innerHTML = html.join('');

    });

    // move next month
    $("#move-next").click(function () {
        var val = -1;
        if (val === -1) {
            cal.prev();
        } else if (val === 1) {
            cal.next();
        }
        var currentDate = moment([cal.getDate().getFullYear(), cal.getDate().getMonth(), cal.getDate().getDate()]);
        var date_month = currentDate.format('MMMM YYYY');

        var renderRange = document.getElementById('renderRange');
        var options = cal.getOptions();
        var viewName = cal.getViewName();

        var html = [];
        if (viewName === 'month' &&
            (!options.month.visibleWeeksCount || options.month.visibleWeeksCount > 4)) {
            html.push(date_month);
        } else {
            html.push(moment(cal.getDateRangeStart().getTime()).format('YYYY.MM.DD'));
            html.push(' ~ ');
            html.push(moment(cal.getDateRangeEnd().getTime()).format(' MM.DD'));
        }
        renderRange.innerHTML = html.join('');
    });

    // move today
    $("#move-today").click(function () {
        cal.today();
        var currentDate = moment([cal.getDate().getFullYear(), cal.getDate().getMonth(), cal.getDate().getDate()]);
        var date_month = currentDate.format('MMMM YYYY');

        var renderRange = document.getElementById('renderRange');
        var options = cal.getOptions();
        var viewName = cal.getViewName();

        var html = [];
        if (viewName === 'month' &&
            (!options.month.visibleWeeksCount || options.month.visibleWeeksCount > 4)) {
            html.push(date_month);
        } else {
            html.push(moment(cal.getDateRangeStart().getTime()).format('YYYY.MM.DD'));
            html.push(' ~ ');
            html.push(moment(cal.getDateRangeEnd().getTime()).format(' MM.DD'));
        }
        renderRange.innerHTML = html.join('');
    });

    // templating
    var templates = {};
    
    $.ajax({
        dataType: "json",
        url: "{{ route('working.showyear') }}",
        type: "GET",
        success: function (data) {
            data.forEach(element => {
                var isi = element.status;
                if(isi == 0){
                    var readonly = true;
                }else{
                    var readonly = false;
                }
                cal.createSchedules([
                    {
                        id: element.id,
                        calendarId: element.id,
                        title: element.head,
                        body: element.keterangan,
                        category: 'time',
                        start: element.kalender_date,
                        isReadOnly: readonly
                        // start: new Date('2022-05-01T09:00:00'),
                    }
                ]);
                if(isi==0){
                    cal.setCalendarColor(element.id, {
                        color: '#d22d3d',
                        bgColor: '#d22d3d',
                        borderColor: '#d22d3d',
                        dragBgColor: '#d22d3d',
                    });
                }else{
                    cal.setCalendarColor(element.id, {
                        color: '#40963b',
                        bgColor: '#40963b',
                        borderColor: '#40963b',
                        dragBgColor: '#40963b',
                    });
                }

            });

        },
        error: function(data){
            // console.log(data);
        },
    });

    </script>

@endpush

@section('isi')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3> Working Calendar Schedule</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
{{--  --}}
<div id="createSchedule" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create Schedule</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal">
                    <div class="form-group">
                        <label for="title" class="col-sm-2 control-label">Title</label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" name="title" id="title" />
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="location" class="col-sm-2 control-label">Location</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="location" id="location">
                                <option value="">--Select--</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="user" class="col-sm-2 control-label">User</label>
                        <div class="col-sm-10">
                            <select class="form-control" name="user" id="user">
                                <option value="">--Select--</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="startDate" class="col-sm-2 control-label">Start date</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="startDate" placeholder="Start date" />
                            <div id="startpickerContainer" style="margin-top: -1px;"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="endDate" class="col-sm-2 control-label">End date</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="endDate" placeholder="End date" />
                            <div id="endpickerContainer" style="margin-top: -1px;"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10">
                            <button id="btn-save-schedule" type="button" class="btn btn-default">Add Schedule</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid calendar-basic">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    {{-- <form action="{{ route('working.ajax', 'working') }}" method="post" enctype="multipart/form-data">
                    @csrf --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div id="menu">
                                    <div id="menu-navi">
                                        <div class="menu-navi-left">
                                            <button class="btn btn-primary move-today" type="button"
                                                data-action="move-today" id="move-today">Today</button>
                                        </div>
                                        <div class="render-range menu-navi-center" id="renderRange"></div>
                                        <div class="menu-navi-right">
                                            <button class="btn btn-primary" id="dropdownMenu-calendarType" type="button"
                                                data-bs-toggle="dropdown"><i id="calendarTypeIcon"></i><span
                                                    id="calendarTypeName">Dropdown</span><i
                                                    class="fa fa-angle-down"></i></button>
                                            <ul class="dropdown-menu" role="menu">
                                                {{-- <li role="presentation">
                                                    <a class="dropdown-menu-title" role="menuitem" data-action="toggle-daily"><i class="fa fa-bars"></i>Daily</a>
                                                </li>
                                                <li role="presentation">
                                                    <a class="dropdown-menu-title" role="menuitem" data-action="toggle-weekly"><i class="fa fa-th-large"></i>Weekly</a>
                                                </li> --}}
                                                <li role="presentation">
                                                    <a class="dropdown-menu-title" role="menuitem" data-action="toggle-monthly"><i class="fa fa-th"></i>Month</a>
                                                </li>
                                                {{-- <li role="presentation">
                                                    <a class="dropdown-menu-title" role="menuitem" data-action="toggle-weeks2"><i class="fa fa-th-large"></i>2 weeks</a>
                                                </li>
                                                <li role="presentation">
                                                    <a class="dropdown-menu-title" role="menuitem" data-action="toggle-weeks3"><i class="fa fa-th-large"></i>3 weeks</a>
                                                </li> --}}
                                                <li class="dropdown-divider" role="presentation">
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem" data-action="toggle-workweek">
                                                        <input class="tui-full-calendar-checkbox-square" type="checkbox" value="toggle-workweek" checked=""><span class="checkbox-title"></span>Show weekends
                                                    </a>
                                                </li>
                                                {{-- <li role="presentation">
                                                    <a role="menuitem" data-action="toggle-start-day-1">
                                                        <input class="tui-full-calendar-checkbox-square" type="checkbox" value="toggle-start-day-1"><span class="checkbox-title"></span>Start Week on Monday
                                                    </a>
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem" data-action="toggle-narrow-weekend">
                                                        <input class="tui-full-calendar-checkbox-square" type="checkbox" value="toggle-narrow-weekend"><span class="checkbox-title"></span>Narrower than weekdays
                                                    </a>
                                                </li> --}}
                                            </ul>
                                            <div class="move-btn">
                                                <button class="btn btn-primary move-day" type="button" data-action="move-next" id="move-next"><i class="fa fa-angle-left" data-action="move-next"></i></button>
                                                <button class="btn btn-primary move-day" type="button" data-action="move-prev" id="move-prev"><i class="fa fa-angle-right" data-action="move-prev"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="lnb">
                                    @can('create working')
                                    <div class="lnb-new-schedule">
                                        <a href="{{route('working.cr')}}" class='btn btn-primary' type='button' data-container='body' data-bs-toggle='tooltip' data-bs-placement='top' title='Edit Data'><i class='icofont icofont-plus'></i> Add Schedule</a>
                                    </div>
                                    @endcan
                                    <div class="lnb-calendars" id="lnb-calendars_new">
                                        <div class="lnb-calendars-d1" id="calendarList"></div>
                                        <div class="lnb-calendars-item m-0 p-0">
                                            <label>
                                                <input class="tui-full-calendar-checkbox-square" type="checkbox" value="all" checked=""><span></span><strong>View all</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div id="right">
                                    <div id="calendar_new"></div>
                                </div>
                            </div>
                        </div>
                    {{-- </form> --}}

                </div>
            </div>
            @can('view working')
            <div class="card">
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="calendar_year">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    @can('edit working')
                                    <th>Action</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endcan
            
        </div>
    </div>
</div>
@endsection
