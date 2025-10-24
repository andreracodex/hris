@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/daterange-picker.css') }}">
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

        $.fn.dataTable.ext.errMode = 'throw';

        function updateDataTableSelectAllCtrl(table) {
            var fingerprint_id = $('#fingerprint_id').val();
        }

        function cb(start, end) {
            $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }

        var range = $('#reportrange').val();
        var check = $('#check').val();
        var fingerprint_id = $('#fingerprint_id').val();

        var table = $('#log').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            orderable: false,
            serverSide: true,
            autoWidth: false,
            ajax:   {
                url : "{{ route('schedule.index') }}",
                type: "GET",
                data: function(d){
                    d.fingerprint_id = fingerprint_id;
                    d.range = range;
                    d.check = check;
                    return d
                }
            },
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data Summary Log',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Summary Log',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Summary Log',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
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
                [7, 14, 30, -1],
                [7, 14, 30, "All"]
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
                    data: 'id',
                    name: 'id',
                    orderable: false,
                },
                {
                    data: 'fk_finger',
                    name: 'fk_finger',
                    // visible: false,
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'shift',
                    name: 'shift',
                    render: function (data, type, row) {
                        if(row.shift == 0) {
                            return '<span class="badge badge-info"> - </span>';
                        }else if (row.shift == 1) {
                            return '<span class="badge badge-dark"> NS </span>';
                        }else if(row.shift == 2) {
                            return '<span class="badge badge-dark"> A </span>';
                        }else if(row.shift == 3) {
                            return '<span class="badge badge-dark"> B </span>';
                        }else if(row.shift == 4) {
                            return '<span class="badge badge-dark"> C </span>';
                        }else if(row.shift == 5) {
                            return '<span class="badge badge-warning"> LS1 </span>';
                        }else{
                            return '<span class="badge badge-warning"> LS2 </span>';
                        }
                    }
                },
                {
                    data: 'jadwal_masuk',
                    name: 'jadwal_masuk'
                },
                {
                    data: 'masuk_jam',
                    name: 'masuk_jam'
                },
                {
                    data: 'pulang_jam',
                    name: 'pulang_jam'
                },
                {
                    data: 'standart',
                    name: 'standart'
                },
                {
                    data: 'check',
                    name: 'check',
                    render: function (data, type, row) {
                        if (row.check == 0) {
                            return '<span class="badge badge-danger"> A </span>';
                        }else if(row.check == 1) {
                            return '<span class="badge badge-primary"> OK </span>';
                        }else if(row.check == 2) {
                            return '<span class="badge badge-warning"> CHK </span>';
                        }else if(row.check == 3) {
                            return '<span class="badge badge-info"> LBR </span>';
                        }else if(row.check == 4) {
                            return '<span class="badge badge-danger"> NCK </span>';
                        }else{
                            return '<span class="badge badge-info"> - </span>';
                        }
                    }
                },
                {
                    data: 'flag',
                    name: 'flag',
                    render: function (data, type, row) {
                        if (row.flag == 4) {
                            return '<span class="badge badge-primary"> SKT </span>';
                        }else if(row.flag == 5) {
                            return '<span class="badge badge-warning"> IJN </span>';
                        }else if(row.flag == 6) {
                            return '<span class="badge badge-primary"> CKH </span>';
                        }else if(row.flag == 7) {
                            return '<span class="badge badge-primary"> CTH </span>';
                        }else if(row.flag == 8) {
                            return '<span class="badge badge-danger"> LIBUR P </span>';
                        }else if(row.flag == 9) {
                            return '<span class="badge badge-danger"> DTL </span>';
                        }else if(row.flag == 10) {
                            return '<span class="badge badge-danger"> PUC </span>';
                        }else if(row.flag == 11) {
                            return '<span class="badge badge-primary"> OVD </span>';
                        }else if(row.flag == 12) {
                            return '<span class="badge badge-warning"> TKR </span>';
                        }else if(row.flag == 13) {
                            return '<span class="badge badge-info"> LBR </span>';
                        }else if(row.flag == 1) {
                            return '<span class="badge badge-primary"> OK </span>';
                        }
                        else{
                            return '<span class="badge badge-info"> - </span>';
                        }
                    }
                },
                {
                    data: 'flags',
                    name: 'flags',
                },
                // {
                //     data: 'standar_jam',
                //     name: 'standar_jam'
                // },
                {
                    data: 'min_jam',
                    name: 'min_jam',
                },
                {
                    data: 'min_menit',
                    name: 'min_menit'
                },
                {
                    data: 'terlambat',
                    name: 'terlambat'
                },
                {
                    data: 'terlambat_jam',
                    name: 'terlambat_jam'
                },
                {
                    data: 'perbedaan',
                    name: 'perbedaan'
                },
                {
                    data: 'perbedaan_jam',
                    name: 'perbedaan_jam'
                },
                @can('view potongan')
                {
                    data: 'potongan',
                    name: 'potongan',
                },
                {
                    data: 'harian',
                    name: 'harian',
                },
                {
                    data: 'total',
                    name: 'total',
                },
                @endcan
                {
                    data: 'keterangan',
                    name: 'keterangan',
                },
            ],
            columnDefs: [
                {
                    targets: [5],
                    orderData: [5],
                },
            ],
        });

        $('#fingerprint_id').on('change', function(selected) {
            fingerprint_id = $('#fingerprint_id').val();
            $('#log').DataTable().ajax.reload()
        });

        $('#reportrange').on('change', function(selected) {
            range = $('#reportrange').val();
            $('#log').DataTable().ajax.reload()
        });

        $('#check').on('change', function(selected) {
            check = $('#check').val();
            $('#log').DataTable().ajax.reload()
        });

        $('#log').on('draw.dt', function () {
            $('#log').Tabledit({
                url: "{{ route('schedule.edit') }}",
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
                        class: '',
                        html: '<i class="fa fa-save"></i>',
                        action: 'save'
                    },
                    confirm: {
                        class: 'btn btn-sm btn-danger',
                        html: 'delete'
                    }
                },
                columns: {
                    identifier: [0, 'id'],
                    editable: [
                        [1, 'fk_finger'],
                        [5, 'masuk_jam' ],
                        [6, 'pulang_jam' ],
                        [10, 'flags', 
                        '{"4": "Sakit", "5": "Ijin", "6": "Cuti Khusus", "7": "Cuti Tahunan", "8": "Libur P",  "9": "Terlambat", "10": "Pulang Cepat", "11":"Over Day", "12":"Tukar Jam", "13":"Day Off"}'],
                        [20, 'keterangan' ],
                    ]
                },
                restoreButton: false,
                onSuccess: function (data, textStatus, jqXHR) {
                    // console.log(data);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'success',
                        title: 'Your data has been saved',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#log').DataTable().ajax.reload();
                },
                onFail:function (data, textStatus, jqXHR){
                    // console.log(data);
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: 'Your input wrong',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#log').DataTable().ajax.reload();
                }
            });
        });

        var start = moment().subtract(29, 'days');
        var end = moment();  

        $('#reportrange').daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment()],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);
        cb(start, end);

    });
</script>
@endpush

@section('isi')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Employee Report</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">

        @can('view empreport')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Employee Report</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6 col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Nama Karyawan</label>
                                <select name="fingerprint_id" id="fingerprint_id" class="form-control js-example-basic-single"
                                    required>
                                    <option value="0" selected>Choose Nama Karyawan !</option>
                                    @foreach ($employee as $item)
                                    <option value="{{ $item->fingerprint_id }}" {{ $logs->fk_finger == $item->fingerprint_id ? 'selected' : '' }}>
                                        {{ $item->username->name }} - {{ $item->divisi->nama_divisions }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Nama required</div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Status Check</label>
                                <select name="check" id="check" class="form-control js-example-basic-single"
                                    required>
                                    <option value="0" selected>All</option>
                                    <option value="1" >Alpha</option>
                                    <option value="2" >OK</option>
                                    <option value="3" >Check</option>
                                    <option value="4" >Libur Nasional / Minggu</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Range</label>
                                <input class="form-control digits" id="reportrange" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="table table-hover table-responsive">
                            <table id="log">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>FID</th>
                                        <th>Name</th>
                                        <th>Shift</th>
                                        <th>Tgl Kerja</th>
                                        <th>Time Masuk</th>
                                        <th>Time Keluar</th>
                                        <th>Stnd</th>
                                        <th>Check</th>
                                        <th>Status</th>
                                        <th>Flag</th>
                                        <th>J.Jam</th>
                                        <th>J.Menit</th>
                                        <th>Late(menit)</th>
                                        <th>Late(jam)</th>
                                        <th>Diff(menit)</th>
                                        <th>Diff(jam)</th>
                                        @can('view potongan')
                                        <th>Cut</th>
                                        <th>Pay</th> 
                                        <th>Total</th>    
                                        @endcan
                                        <th>Ket.</th>   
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
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->
@endsection
