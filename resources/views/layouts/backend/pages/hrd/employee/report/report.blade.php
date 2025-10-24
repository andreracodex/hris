@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-datepicker.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/sweet-alert/sweetalert2.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/bootstrap-datepicker.id.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatables/buttons.server-side.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/jszip.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/buttons.colVis.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/pdfmake.min.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/vfs_fonts.js') }}"></script>
<script src="{{ asset('/assets/js/datatable/datatable-extension/jquery.tabledit.min.js') }}"></script>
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

        $.fn.dataTable.ext.errMode = 'throw';
        var check = $('#check').val();
        var period_id = $('#period_id').val();
        var table = $('#report').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: {
                url : "{{ route('report.index') }}",
                type: "GET",
                data: function(d){
                    d.check = check;
                    d.period_id = period_id;
                    return d
                }
            },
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
                    title: 'Report Payroll',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Report Payroll',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Report Payroll',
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
            //         data: 'DT_RowIndex',
            //         name: 'DT_RowIndex'
            //     },
                {       
                    data: 'ID',
                    name: 'ID'
                },
                {
                    data: 'nik',
                    name: 'nik'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'department',
                    name: 'department'
                },
                {
                    data: 'division',
                    name: 'division'
                },
                {
                    data: 'cost_center',
                    name: 'cost_center'
                },
                {
                    data: 'salary',
                    name: 'salary',
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'allowance',
                    name: 'allowance'
                },
                {
                    data: 'deduction',
                    name: 'deduction',
                },
                {
                    data: 'manual_benefits',
                    name: 'manual_benefits',
                },
                {
                    data: 'manual_deduction',
                    name: 'manual_deduction',
                },
                {
                    data: 'is_shift',
                    name: 'is_shift',
                    render: function (data, type, row) {
                        if (row.is_shift == 1) {
                            return '<span class="badge badge-primary"> Non Shift </span>';
                        } else {
                            return '<span class="badge badge-danger"> Shift </span>';
                        }
                    }
                },
                {
                    data: 'period',
                    name: 'period'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    sortable: false,
                },

            ],
            order: [
                [ 1, 'ASC' ],
            ]
        });

        $('#check').on('change', function(selected) {
            check = $('#check').val();
            $('#report').DataTable().ajax.reload()
        });

        $('#period_id').on('change', function(selected) {
            period_id = $('#period_id').val();
            $('#report').DataTable().ajax.reload()
        });
    });

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.fn.dataTable.ext.errMode = 'throw';
        var check = $('#check_manual').val();
        var period_id_manual = $('#period_id_manual').val();
        var table = $('#report_manual').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: {
                url : "{{ route('report.index') }}",
                type: "GET",
                data: function(d){
                    d.check = check;
                    d.period_id = period_id_manual;
                    return d
                }
            },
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
                    title: 'Report Payroll',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Report Payroll',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Report Payroll',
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
            //         data: 'DT_RowIndex',
            //         name: 'DT_RowIndex'
            //     },
                {       
                    data: 'ID',
                    name: 'ID'
                },
                {
                    data: 'nik',
                    name: 'nik'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'department',
                    name: 'department'
                },
                {
                    data: 'division',
                    name: 'division'
                },
                {
                    data: 'cost_center',
                    name: 'cost_center'
                },
                {
                    data: 'salary',
                    name: 'salary',
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'allowance',
                    name: 'allowance'
                },
                {
                    data: 'deduction',
                    name: 'deduction',
                },
                {
                    data: 'manual_benefits',
                    name: 'manual_benefits',
                },
                {
                    data: 'manual_deduction',
                    name: 'manual_deduction',
                },
                {
                    data: 'is_shift',
                    name: 'is_shift',
                    render: function (data, type, row) {
                        if (row.is_shift == 1) {
                            return '<span class="badge badge-primary"> Non Shift </span>';
                        } else {
                            return '<span class="badge badge-danger"> Shift </span>';
                        }
                    }
                },
                {
                    data: 'period',
                    name: 'period'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    sortable: false,
                },

            ],
        });

        $('#check_manual').on('change', function(selected) {
            check = $('#check_manual').val();
            $('#report_manual').DataTable().ajax.reload()
        });

        $('#period_id_manual').on('change', function(selected) {
            period_id_manual = $('#period_id_manual').val();
            $('#report_manual').DataTable().ajax.reload()
        });
    });


    @can('edit manualpayslip')
    $('#report_manual').on('draw.dt', function () {
        $('#report_manual').Tabledit({
            url: "{{ route('report.edit') }}",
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
                    class: 'btn btn-sm btn-rounded btn-primary',
                    html: '<i class="fa fa-pencil"></i>',
                    action: 'edit'
                },
                save: {
                    class: 'btn btn-sm btn-rounded btn-danger',
                    html: '<i class="fa fa-save"></i>',
                    action: 'save'
                },
                confirm: {
                    class: 'btn btn-sm btn-rounded btn-danger',
                    html: '<i class="fa fa-trash"></i>',
                    action: 'delete'
                }
            },
            columns: {
                identifier: [0, 'ID'],
                editable: [
                    [6, 'salary' ],
                    [7, 'amount' ],
                    [8, 'allowance'],
                    [9, 'deduction'],
                    [10, 'manual_deduction'],
                    [11, 'manual_benefits'],
                ]
            },
            restoreButton: false,
            onDraw: function(jqXHR) {
                // console.log(jqXHR);
            },
            onSuccess: function (data, textStatus, jqXHR) {
                if(data.action == 'save'){
                    $('#report_manual').DataTable().ajax.reload();
                }
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Your data has been saved',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#report_manual').DataTable().ajax.reload();
            },
            onFail:function (jqXHR, textStatus, errorThrown){
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'Pay Slip Amount',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#report_manual').DataTable().ajax.reload();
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
                <h3>Report<br></h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
@can('view payslipreport')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Payroll Report Auto</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Status Check</label>
                                <select name="check" id="check" class="form-control js-example-basic-single"
                                    required>
                                    <option value="2" >Auto</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Periode</label>
                                <select name="period_id" id="period_id" class="form-control js-example-basic-single"
                                    required>
                                    <option value="0" @if ($period_now->id == NULL) selected @endif >Choose Period !</option>
                                    @foreach ($period as $item)
                                    <option value="{{ $item->id }}" {{ $period_now->id == $item->id ? 'selected' : '' }}>
                                        {{ $item->period_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Period required</div>
                            </div>
                        </div>
                    </div>
                    
                    <h2 class="float-right">
                        <a href="{{route('payroll.reportall')}}" class="btn btn-primary">Cetak All Slip</a></h2>
                    <div class="table table-hover table-responsive">
                        <table id="report">
                            <thead>
                                <tr>
                                    <th>ID.</th>
                                    <th>NIK</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Division</th>
                                    <th>C.Center</th>
                                    <th>Salary</th>
                                    <th>OverTime</th>
                                    <th>Allowance</th>
                                    <th>Deduction</th>
                                    <th>Man. Benefit</th>
                                    <th>Man. Deduction</th>
                                    <th>Shift Group</th>
                                    <th>Period</th>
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
    </div>
</div>
@endcan

@can('view manualpayslip')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Payroll Report Manual</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Status Check</label>
                                <select name="check_manual" id="check_manual" class="form-control js-example-basic-single"
                                    required>
                                        <option value="0" selected>All</option>
                                        <option value="1" >Manual</option>    
                                        <option value="2" >Auto</option>    
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Periode</label>
                                <select name="period_id_manual" id="period_id_manual" class="form-control js-example-basic-single"
                                    required>
                                    <option value="0" @if ($period_now->id == NULL) selected @endif >Choose Period !</option>
                                    @foreach ($period as $item)
                                    <option value="{{ $item->id }}" {{ $period_now->id == $item->id ? 'selected' : '' }}>
                                        {{ $item->period_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Nama required</div>
                            </div>
                        </div>   
                    </div>
                    
                    <h2 class="float-right">
                        <a href="{{url('report/file-export/xlsx')}}" class="btn btn-success">Export To BCA</a></h2>
                    <div class="table table-hover table-responsive">
                        <table id="report_manual">
                            <thead>
                                <tr>
                                    <th>ID.</th>
                                    <th>NIK</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Division</th>
                                    <th>C.Center</th>
                                    <th>Salary</th>
                                    <th>OverTime</th>
                                    <th>Allowance</th>
                                    <th>Deduction</th>
                                    <th>Man. Benefit</th>
                                    <th>Man. Deduction</th>
                                    <th>Shift Group</th>
                                    <th>Period</th>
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
    </div>
</div>
@endcan
<!-- Container-fluid Ends-->

@endsection
