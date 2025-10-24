@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-clockpicker.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/time-picker/bootstrap-clockpicker.min.js') }}"></script>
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
<script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('/assets/js/form-validation-custom.js') }}"></script>
<script type="text/javascript">
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        var table = $('#shift').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: "{{ route('shift.index') }}",
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data Jadwal',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Jadwal',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Jadwal',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Jadwal',
                    titleAttr: 'Cetak Print',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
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
                    name: 'DT_RowIndex'
                },
                {
                    data: 'nama',
                    name: 'nama'
                },
                {
                    data: 'start_kerja',
                    name: 'start_kerja'
                },
                {
                    data: 'end_kerja',
                    name: 'end_kerja'
                },
                {
                    data: 'group',
                    name: 'group'
                },
                {
                    data: 'jam_kerja',
                    name: 'jam_kerja'
                },
                {
                    data: 'total',
                    name: 'total'
                },
                {
                    data: 'keterangan',
                    name: 'keterangan'
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function (data, type, row) {
                        if (row.is_active === 1) {
                            return '<span class="badge badge-primary"> Active </span>';
                        } else {
                            return '<span class="badge badge-danger"> Not Active </span>';
                        }
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    searchable:false,
                    orderable:false
                }
            ],
        });
    });
    $(function () {
        'use strict';
        window.addEventListener('load', function () {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function (form) {
                form.addEventListener('submit', function (event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    });
    $(function () {
        'use strict';
        var input = $('#start_kerja');
        var input2 = $('#end_kerja');

        input.clockpicker({
            autoclose: true
        });

        input2.clockpicker({
            autoclose: true
        });


        // Manual operations
        $('#start_kerja').click(function(e){
            // Have to stop propagation here
            e.stopPropagation();
            input.clockpicker('show')
                    .clockpicker('toggleView', 'minutes');
        });
        $('#end_kerja').click(function(e){
            // Have to stop propagation here
            e.stopPropagation();
            input2.clockpicker('show')
                    .clockpicker('toggleView', 'minutes');
        });
    });

</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Shift Schedule</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('create shift')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('shift.create') }}" method="POST" novalidate="">
                @csrf
                @include('layouts.backend.pages.hrd.employee.jadwal.partials.form-control-jadwal',  ['submit' => 'Create'])
            </form>
        </div>
        @endcan

        @can('view shift')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Shift of Schedule</h5>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="shift">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Shift</th>
                                    <th>Jam Start</th>
                                    <th>Jam End</th>
                                    <th>Group</th>
                                    <th>Jam Kerja</th>
                                    <th>Total Jam Kerja</th>
                                    <th>Keterangan</th>
                                    <th>Active</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
