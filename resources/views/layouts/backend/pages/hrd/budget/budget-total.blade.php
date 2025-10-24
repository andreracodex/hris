@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-clockpicker.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/dataTables.checkboxes.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/sweet-alert/sweetalert2.js') }}"></script>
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

        $.fn.DataTable.ext.errMode = 'throw';

        var active = $('#active').val();
        var table = $('#budget').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            orderable: true,
            serverSide: true,
            autoWidth: true,
            ajax: {
                url: "{{ route('budget.total') }}",
                type: "GET",
                data: function(d){
                    d.active = active;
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
                    title: 'List SPL',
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
            select: true,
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
                //     name: 'DT_RowIndex',
                // },
                {
                    data: 'ID',
                    name: 'ID',
                },
                {
                    data: 'name',
                    name: 'name',
                },
                {
                    data: 'department',
                    name: 'department',
                },
                {
                    data: 'divisi',
                    name: 'divisi',
                },
                {
                    data: 'date_budget',
                    name: 'date_budget',
                },
                {
                    data: 'hours_first',
                    name: 'hours_first',
                },
                {
                    data: 'hours_two',
                    name: 'hours_two',
                },
                {
                    data: 'totals',
                    name: 'totals',
                },
                {
                    data: 'state',
                    name: 'state',
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function (data, type, row) {
                        if (row.status == 3) {
                            return '<span class="badge badge-primary"> Approved </span>';
                        }else if(row.status == 2){
                            return '<span class="badge badge-danger"> Rejected </span>';
                        }else if(row.status == 1){
                            return '<span class="badge badge-warning"> Checked </span>';
                        }else{

                        }
                    }
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function (data, type, row) {
                        if (row.is_active == 1) {
                            return '<span class="badge badge-primary"> Active </span>';
                        }else{
                            return '<span class="badge badge-danger"> Not Active </span>';
                        }
                    }
                },
            ],
        });

        $('#active').on('change', function(selected) {
            active = $('#active').val();
            $('#budget').DataTable().ajax.reload()
        });
    });

    $('#budget').on('draw.dt', function () {
        $('#budget').Tabledit({
            url: "{{ route('budget.editbudgetall') }}",
            dataType: 'json',
            editButton: true,
            saveButton:true,
            deleteButton: false,
            restoreButton: false,
            hideIdentifier: false,
            inputClass:'form-control input-sm',
            dangerClass:'danger',
            warningClass:'warning',
            buttons: {
                edit: {
                    class: 'btn btn-sm btn-primary',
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
                identifier: [0, 'ID'],
                editable: [
                    [8, 'state', '{"1": "Check", "2": "Rejected", "3": "Approved"}'],
                ]
            },
            onSuccess: function (data, textStatus, jqXHR) {
                // console.log(data);
                if(data.action == 'edit'){
                    $('#budget').DataTable().ajax.reload();
                }

                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Your data has been saved',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#budget').DataTable().ajax.reload();
            },
            onFail:function (data, textStatus, jqXHR){
                // console.log(data.action);
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'Your input wrong',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#budget').DataTable().ajax.reload();
            }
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

</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Budget and Cost</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">

        @can('view budget_total')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of Budget All</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Budget Status</label>
                                <select name="active" id="active" class="form-control js-example-basic-single"
                                    required>
                                    <option value="" selected>All</option>
                                    <option value="0" >Not Active</option>
                                    <option value="1" >Active</option>
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Is required</div>
                            </div>
                        </div>
                        <div class="table table-hover table-responsive">
                            <table id="budget">
                                <thead>
                                    <tr>
                                        {{-- <th>No.</th> --}}
                                        <th>ID.</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Divisi</th>
                                        <th>SPL Date</th>
                                        <th>Jam Pertama</th>
                                        <th>Jam Kedua</th>
                                        <th>Totals</th>
                                        <th>State</th>
                                        <th>Status</th>
                                        <th>Active</th> 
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
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
