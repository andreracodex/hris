@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-datepicker.css') }}">
@endsection

@push('script')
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
        var table = $('#loan').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: "{{ route('loan.index') }}",
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data Loan',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Loan',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns:  ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Loan',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns:  ':visible'
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Loan',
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
                    name: 'DT_RowIndex'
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
                    data: 'pinjaman',
                    name: 'pinjaman',
                    render: function (data, type, row) {
                        if (row.pinjaman === 0) {
                            return '-';
                        } else {
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                {
                    data: 'cicilan',
                    name: 'cicilan',
                    render: function (data, type, row) {
                        if (row.cicilan === 0) {
                            return '-';
                        } else {
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                {
                    data: 'terbayar',
                    name: 'terbayar',
                    render: function (data, type, row) {
                        if (row.terbayar === 0) {
                            return '-';
                        } else {
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                {
                    data: 'bulan',
                    name: 'bulan',
                },
                {
                    data: 'bunga',
                    name: 'bunga',
                },
                {
                    data: 'jenis',
                    name: 'jenis',
                    render: function (data, type, row) {
                        if (row.jenis == 1) {
                            return '<span class="badge badge-primary"> Koperasi </span>';
                        } else if(row.jenis == 2) {
                            return '<span class="badge badge-warning"> Perusahaan </span>';
                        } else{
                            return '<span class="badge badge-danger"> Denda </span>';
                        }
                    }
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function (data, type, row) {
                        if (row.status == 0) {
                            return '<span class="badge badge-danger"> Belum Selesai </span>';
                        } else if (row.status == 1){
                            return '<span class="badge badge-primary"> Sudah Lunas </span>';
                        } else{
                            return '<span class="badge badge-info"> - </span>';
                        }
                    }
                },
                @can('view loan') {
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                }
                @endcan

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
    })
</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Loan Employee <br></h3><strong></strong>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('create loan')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('loan.create') }}" method="POST" novalidate="">
                @csrf
                @include('layouts.backend.pages.hrd.employee.pinjaman.partials.form-pinjaman',  ['submit' => 'Create'])
            </form>
        </div>
        @endcan

        @can('view loan')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of Pinjaman</h5>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="loan">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Pinjaman</th>
                                    <th>Cicilan</th>
                                    <th>Terbayar</th>
                                    <th>Bulan</th>
                                    <th>Bunga(%)</th>
                                    <th>Jenis Pinjaman</th>
                                    <th>Created At</th>
                                    <th>Status</th>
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
