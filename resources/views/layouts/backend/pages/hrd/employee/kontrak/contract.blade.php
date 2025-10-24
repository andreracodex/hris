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
        
        var table = $('#contract').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: "{{ route('contract.index', $contract) }}",
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data Contract',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Contract',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Contract',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Contract',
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
                    data: 'start',
                    name: 'start'
                },
                {
                    data: 'end',
                    name: 'end'
                },
                {
                    data: 'dates',
                    name: 'dates'
                },
                {
                    data: 'old_nik',
                    name: 'old_nik'
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function (data, type, row) {
                        if (row.status == 0) {
                            return '<span class="badge badge-danger"> Not Active </span>';
                        } else if (row.status == 1){
                            return '<span class="badge badge-primary"> Active </span>';
                        } else{
                            return '<span class="badge badge-info"> - </span>';
                        }
                    }
                },
                {
                    data: 'keterangan',
                    name: 'keterangan'
                },

            ],
            order: [
                [ 5, 'desc' ],
            ]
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
    $(function (){
        var old_contract = document.getElementById("old_contract").value;

        if(old_contract == null || old_contract == ""){
            old_contract = '';
        }else{
            var datearray = old_contract.split("/");
            var old_contract = datearray[1] + '/' + datearray[0] + '/' + datearray[2];
        }

        $('#start_contract').datepicker({
            language: 'id',
            startDate: old_contract,
            todayHighlight: true,
            autoclose: true,
        });
        $('#end_contract').datepicker({
            language: 'id',
            todayHighlight: true,
            autoclose: true,
        });
        $('#start_contract').on('changeDate', function(selected) {
            var minDate = new Date(selected.date.valueOf());
            $('#end_contract').datepicker('setStartDate', minDate);
        });

    });
</script>
@endpush

@section('isi')

@if ($errors->any())
<div class="alert alert-danger dismiss-text">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Contract Employee <br></h3><strong>{{ $contract->username->name }}</strong>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('create contract')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('contract.create') }}" method="POST" novalidate="">
                @csrf
                @include('layouts.backend.pages.hrd.employee.kontrak.partials.form-control-kontrak',  ['submit' => 'Create'])
            </form>
        </div>
        @endcan

        @can('view contract')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of Contract</h5>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="contract">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Contract Start</th>
                                    <th>Contract End</th>
                                    <th>Bulan</th>
                                    <th>NIK</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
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
