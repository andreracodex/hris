@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/sweet-alert/sweetalert2.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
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
<script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('/assets/js/form-validation-custom.js') }}"></script>
<script type="text/javascript">
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // Kabag
        $.fn.dataTable.ext.errMode = 'throw';
        var table = $('#splallkabag').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            ajax: "{{ route('spl.spldept') }}",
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
                        columns:':visible'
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
            columns: [
                // {
                //     data: 'DT_RowIndex',
                //     name: 'DT_RowIndex'
                // },
                {
                    data: 'ide',
                    name: 'ide',
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'department',
                    name: 'department',
                },
                {
                    data: 'create_date',
                    name: 'create_date'
                },
                {
                    data: 'spl_start',
                    name: 'spl_start'
                },
                {
                    data: 'spl_end',
                    name: 'spl_end'
                },
                {
                    data: 'jumlah_jam',
                    name: 'jumlah_jam'
                },
                {
                    data: 'kabag',
                    name: 'kabag'
                },
                @can('edit spladmindept')
                {
                    data: 'kabag_br_code',
                    name: 'kabag_br_code',
                    render: function (data, type, row) {
                        if (row.kabag_br_code == 2) {
                            return '<span class="badge badge-primary"> Approved </span>';
                        } else if (row.kabag_br_code == 1) {
                            return '<span class="badge badge-danger"> Rejected </span>';
                        } else {
                            return '<span class="badge badge-warning"> Check </span>';
                        }
                    }
                },
                @endcan
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'keterangan',
                    name: 'keterangan'
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function (data, type, row) {
                        if (row.is_active == 1) {
                            return '<span class="badge badge-primary"> Active </span>';
                        } else {
                            return '<span class="badge badge-danger"> Not Active </span>';
                        }
                    }
                },
            ],
        });
    });

    $('#splallkabag').on('draw.dt', function () {
        $('#splallkabag').Tabledit({
            url: "{{ route('splall.editspldept') }}",
            dataType: 'json',
            editButton: true,
            saveButton:true,
            deleteButton: false,
            hideIdentifier: false,
            inputClass:'form-control input-sm',
            dangerClass:'danger',
            warningClass:'warning',
            buttons: {
                edit: {
                    class: '',
                    html: '<i class="fa fa-pencil"></i>',
                    action: 'edit'
                },
                save: {
                    class: 'btn btn-sm btn-warning',
                    html: '<i class="fa fa-save"></i>',
                    action: 'save'
                },
                confirm: {
                    class: 'btn btn-sm btn-danger',
                    html: '<i class="fa fa-trash"></i>',
                    action: 'delete'
                }
            },
            columns: {
                identifier: [0, 'ide'],
                editable: [
                    [3, 'create_date'],
                    [4, 'spl_start'],
                    [5, 'spl_end'],
                    [7, 'kabag', '{"0": "Check", "1": "Rejected", "2": "Approved"}'],
                ]
            },
            onDraw: function() {
                console.log('onDraw()');
            },
            restoreButton: false,
            onSuccess: function (data, textStatus, jqXHR) {
                // console.log(data);
                if(data.action == 'edit'){
                    $('#splallkabag').DataTable().ajax.reload();
                }

                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Your data has been saved',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#splallkabag').DataTable().ajax.reload();
                $('#splallmanager').DataTable().ajax.reload();
            },
            onFail:function (data, textStatus, jqXHR){
                console.log(data.action);
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'Date cant be Change',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#splallkabag').DataTable().ajax.reload();
            }
        });
    });

    @can('view spladmindeptmanager')
        $(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.fn.dataTable.ext.errMode = 'throw';
            var table = $('#splallmanager').DataTable({
                dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                deferRender: true,
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: "{{ route('spl.spldept') }}",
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
                columns: [
                    // {
                    //     data: 'DT_RowIndex',
                    //     name: 'DT_RowIndex'
                    // },
                    {
                        data: 'ide',
                        name: 'ide',
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'department',
                        name: 'department',
                    },
                    {
                        data: 'create_date',
                        name: 'create_date'
                    },
                    {
                        data: 'spl_start',
                        name: 'spl_start'
                    },
                    {
                        data: 'spl_end',
                        name: 'spl_end'
                    },
                    {
                        data: 'jumlah_jam',
                        name: 'jumlah_jam'
                    },
                    {
                        data: 'kabag_br_code',
                        name: 'kabag_br_code',
                        render: function (data, type, row) {
                            if (row.kabag_br_code == 2) {
                                return '<span class="badge badge-primary"> Approved </span>';
                            } else if (row.kabag_br_code == 1) {
                                return '<span class="badge badge-danger"> Rejected </span>';
                            } else {
                                return '<span class="badge badge-warning"> Check </span>';
                            }
                        }
                    },
                    {
                        data: 'manager',
                        name: 'manager'
                    },
                    @can('edit spladmindept')
                    {
                        data: 'manager_br_code',
                        name: 'manager_br_code',
                        render: function (data, type, row) {
                            if (row.manager_br_code == 2) {
                                return '<span class="badge badge-primary"> Approved </span>';
                            } else if (row.manager_br_code == 1) {
                                return '<span class="badge badge-danger"> Rejected </span>';
                            } else {
                                return '<span class="badge badge-warning"> Check </span>';
                            }
                        }
                    },
                    @endcan
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        render: function (data, type, row) {
                            if (row.is_active == 1) {
                                return '<span class="badge badge-primary"> Active </span>';
                            } else {
                                return '<span class="badge badge-danger"> Not Active </span>';
                            }
                        }
                    },
                ],
            });
        }); 
    @endcan

    @can('view spladmindeptmanager')
        $('#splallmanager').on('draw.dt', function () {
            $('#splallmanager').Tabledit({
                url: "{{ route('splall.editspldeptmanager') }}",
                dataType: 'json',
                editButton: true,
                saveButton:true,
                deleteButton: false,
                hideIdentifier: false,
                inputClass:'form-control input-sm',
                dangerClass:'danger',
                warningClass:'warning',
                buttons: {
                    edit: {
                        class: '',
                        html: '<i class="fa fa-pencil"></i>',
                        action: 'edit'
                    },
                    save: {
                        class: 'btn btn-sm btn-warning',
                        html: '<i class="fa fa-save"></i>',
                        action: 'save'
                    },
                    confirm: {
                        class: 'btn btn-sm btn-danger',
                        html: '<i class="fa fa-trash"></i>',
                        action: 'delete'
                    }
                },
                columns: {
                    identifier: [0, 'ide'],
                    editable: [
                        [3, 'create_date'],
                        [4, 'spl_start'],
                        [5, 'spl_end'],
                        [8, 'manager', '{"0": "Check", "1": "Rejected", "2": "Approved"}'],
                    ]
                },
                onDraw: function() {
                    console.log('onDraw()');
                },
                restoreButton: false,
                onSuccess: function (data, textStatus, jqXHR) {
                    // console.log(data);
                    if(data.action == 'edit'){
                        $('#splallmanager').DataTable().ajax.reload();
                    }

                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Your data has been saved',
                        showConfirmButton: false,
                        timer: 1500
                    });
                        $('#splallmanager').DataTable().ajax.reload();
                },
                onFail:function (data, textStatus, jqXHR){
                    console.log(data.action);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: 'Date cant be Change',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#splallmanager').DataTable().ajax.reload();
                }
            });
        });    
    @endcan
    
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

</script>
@endpush

@section('isi')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Surat Perintah Lembur (Approvals)</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">

        {{-- Kabag --}}
        @can('view spladmindept')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of All SPL Department (Kabag)</h5>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="splallkabag">
                            <thead>
                                <tr>
                                    {{-- <th>No.</th> --}}
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Division</th>
                                    <th>Create Date</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Jumlah Jam</th>
                                    <th>Option Kabag</th>
                                    <th>Approved Kabag</th>
                                    <th>Amount</th>
                                    <th>Keterangan</th>
                                    <th>Active</th>
                                    @can('edit spladmindept')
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
        </div>
        @endcan

        {{-- Manager --}}
        @can('view spladmindeptmanager')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of All SPL Department (Manager)</h5>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="splallmanager">
                            <thead>
                                <tr>
                                    {{-- <th>No.</th> --}}
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Dept.</th>
                                    <th>Create Date</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Jumlah Jam</th>
                                    <th>Kabag</th>
                                    <th>Option Manager</th>
                                    <th>Approved Manager</th>    
                                    <th>Keterangan</th>
                                    <th>Active</th>
                                    @can('edit spladmindept')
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
        </div>
        @endcan
    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
