@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/daterange-picker.css') }}">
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
<script src="{{ asset('/assets/js/datatable/datatable-extension/jquery.tabledit.js') }}"></script>
<script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('/assets/js/form-validation-custom.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/daterange-picker/moment.min.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/daterange-picker/daterangepicker.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/daterange-picker/daterange-picker.custom.js') }}"></script>
<script type="text/javascript">
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    
        function cb(start, end) {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }

        var range = $('#reportrange').val();
        var employee_id = $('#employee_id').val();
        var kabag = $('#kabag').val();

        var table = $('#splall').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            orderable: true,
            serverSide: true,
            autoWidth: false,
            ajax: {
                url : "{{ route('spl.splall') }}",
                type: "GET",
                data: function(d){
                    d.employee_id = employee_id;
                    d.range = range;
                    d.kabag = kabag;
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
                    data: 'divisions',
                    name: 'divisions',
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
                    data: 'l1',
                    name: 'l1'
                },
                {
                    data: 'l2',
                    name: 'l2'
                },
                {
                    data: 'actual_start',
                    name: 'actual_start'
                },
                {
                    data: 'actual_end',
                    name: 'actual_end'
                },
                {
                    data: 'jenis_spl',
                    name: 'jenis_spl',
                    render: function (data, type, row) {
                        if (row.jenis_spl == 0) {
                            return '<span class="badge badge-info"> OT </span>';
                        } else {
                            return '<span class="badge badge-danger"> OD </span>';
                        }
                    }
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
                {
                    data: 'spl_status',
                    name: 'spl_status',
                    render: function (data, type, row) {
                        if (row.spl_status == 2) {
                            return '<span class="badge badge-primary"> Approved </span>';
                        } else if (row.spl_status == 1) {
                            return '<span class="badge badge-danger"> Rejected </span>';
                        } else {
                            return '<span class="badge badge-warning"> Check </span>';
                        }
                    }
                },
                {
                    data: 'spl_hr',
                    name: 'spl_hr'
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'keterangan',
                    name: 'keterangan'
                },
                {
                    data: 'spl_option',
                    name: 'spl_option'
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
            // Function Total
            footerCallback: function (row, data, start, end, display) {
                document.querySelectorAll('.ini_button').forEach(function(a){
                    a.remove()
                })
                var api = this.api();
    
                // Remove the formatting to get integer data for summation
                var intVal = function (i) {
                    return typeof i === 'string' ? i.replace(/[^0-9]/g, '')  * 1 : typeof i === 'number' ? i : 0;
                };
    
                // Total over all pages
                total = api
                    .column(13)
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
    
                // Total over this page
                pageTotal = api
                    .column(13, { page: 'current' })
                    .data()
                    .reduce(function (a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);
    
                // format rupiah
                function convertToRupiah(angka)
                {
                    var rupiah = '';		
                    var angkarev = angka.toString().split('').reverse().join('');
                    for(var i = 0; i < angkarev.length; i++) if(i%3 == 0) rupiah += angkarev.substr(i,3)+'.';
                    return 'Rp. '+rupiah.split('',rupiah.length-1).reverse().join('');
                }

                // Update footer
                $(api.column(13).footer()).html(convertToRupiah(pageTotal/100|0) + ' ( Total : ' + (total/100|0) + ')');
            },
        });

        $('#employee_id').on('change', function(selected) {
            employee_id = $('#employee_id').val();
            $('#splall').DataTable().ajax.reload()
        });

        $('#reportrange').on('change', function(selected) {
            range = $('#reportrange').val();
            $('#splall').DataTable().ajax.reload()
        });

        $('#kabag').on('change', function(selected) {
            kabag = $('#kabag').val();
            $('#splall').DataTable().ajax.reload()
        });

    });

    $('#splall').on('draw.dt', function () {
        if($("#splall tfoot tr td").hasClass("dataTables_empty")) {
            $('.ini_button').remove();
        }

        $('#splall').Tabledit({
            url: "{{ route('splall.edit') }}",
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
                    class: 'btn btn-sm btn-warning edit',
                    html: '<span class="fa fa-pencil"></span>',
                    action: 'edit'
                },
                delete: {
                    class: 'btn btn-sm btn-danger delete',
                    html: '<span class="fa fa-trash"></span>',
                    action: 'delete'
                },
                save: {
                    class: 'btn btn-sm btn-primary save',
                    html: 'Save'
                },
                restore: {
                    class: 'btn btn-sm btn-warning restore',
                    html: 'Restore',
                    action: 'restore'
                },
                confirm: {
                    class: 'btn btn-sm btn-danger confirm',
                    html: 'Confirm'
                }
            },
            columns: {
                identifier: [0, 'ide'],
                editable: [
                    [3, 'create_date' ],
                    [4, 'spl_start' ],
                    [5, 'spl_end' ],
                    [15, 'spl_status', '{"0": "Check", "1": "Rejected", "2": "Approved"}'],
                ]
            },
            restoreButton: false,
            onSuccess: function (data, textStatus, jqXHR) {
                if(data.action == 'save'){
                    $('#splall').DataTable().ajax.reload();
                }
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Your data has been saved',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#splall').DataTable().ajax.reload();
            },
            onFail:function (data, textStatus, jqXHR){
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'SPL Not Approved Yet',
                    showConfirmButton: false,
                    timer: 1500
                });
                $('#splall').DataTable().ajax.reload();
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
                <h3>Surat Perintah Lembur All</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">

        @can('view spladmin')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of All SPL</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Range</label>
                                <input class="form-control digits" data-position="top left" placeholder="top left" id="reportrange" type="text" data-bs-original-title title="">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Nama Karyawan</label>
                                <select name="employee_id" id="employee_id" class="form-control js-example-basic-single"
                                    required>
                                    <option value="0" @if ($spl->employee_id == NULL) selected @endif >Choose Nama Karyawan !</option>
                                    @foreach ($employee as $item)
                                    <option value="{{ $item->id }}" {{ $spl->employee_id == $item->id ? 'selected' : '' }}>
                                        {{ $item->username->name }} - {{ $item->divisi->nama_divisions }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Nama required</div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">SPL Manager</label>
                                <select name="kabag" id="kabag" class="form-control js-example-basic-single"
                                    required>
                                    <option value="0" >Check</option>
                                    <option value="1" >Rejected Kabag</option>
                                    <option value="2" >Approved Kabag</option>
                                    <option value="3" >Rejected Manager</option>
                                    <option value="4" >Approved Manager</option>
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Is required</div>
                            </div>
                        </div>
                        <div class="table table-hover table-responsive">
                            <table id="splall">
                                <thead>
                                    <tr>
                                        {{-- <th>No.</th> --}}
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Divisi</th>
                                        <th>Date SPL</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Jumlah Jam</th>
                                        <th>1.5</th>
                                        <th>2</th>
                                        <th>Actual Start</th>
                                        <th>Actual End</th>
                                        <th>Status</th>
                                        <th>Approved Kabag</th>
                                        <th>Approved Manager</th>
                                        <th>Aproved HR</th>
                                        <th></th>
                                        <th>Amount</th>
                                        <th>Ket.</th>
                                        <th>Option</th>
                                        <th>Active</th>
                                        @can('edit spladmin')
                                        <th>Action</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="14" style="text-align:right">:</th>
                                    </tr>
                                </tfoot>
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
