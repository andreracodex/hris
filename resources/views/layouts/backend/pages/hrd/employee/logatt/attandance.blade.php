@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
@endsection

@push('script')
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
<script type="text/javascript">
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        var table = $('#log').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            orderable: true,
            serverSide: true,
            autoWidth: true,
            ajax: "{{ route('log.index') }}",
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Log Absen Pegawai',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Log Absen Pegawai',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Log Absen Pegawai',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'print',
                    customize: function (win) {
                        $(win.document.body).css('font-size', '10px')
                        .prepend(
                            '<img src="https://www.linkpicture.com/q/logo-new_3.png" style="position:absolute; top:0; left:0; width:150px;"/>'
                        );
                        $(win.document.body).find('table').addClass('display').css('font-size', '8px');
                        $(win.document.body).find('tr:nth-child(odd) td').each(function(index){
                            $(this).css('background-color','#D0D0D0');
                        });
                        $(win.document.body).find('h1')
                        .css('text-align','center')
                        .css('font-size','16px');
                    },
                    text: '<i class="fa fa-print"></i>',
                    title: 'Log Absen Pegawai',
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
            columns: [{
                    data: 'uid',
                    name: 'uid',
                    searchable:false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'waktu_check_log',
                    name: 'waktu_check_log'
                },
                {
                    data: 'fingerprint_id',
                    name: 'fingerprint_id'
                },
                {
                    data: 'verify_mode',
                    name: 'verify_mode'
                },
                {
                    data: 'status_check_log',
                    name: 'status_check_log',
                    render: function (data, type, row) {
                        if(row.status_check_log == 1){
                            return '<span class="badge badge-primary"> Masuk </span>';
                        }else if(row.status_check_log == 2){
                            return '<span class="badge badge-danger"> Keluar </span>';
                        }else{
                            return '<span class="badge badge-info"> Unconditional </span>'
                        }
                    }
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
            ],
        });
    });

</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Log Absen</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">

        @can('view log')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Log Attandance</h5>
                </div>
                <div class="card-body">
                    <div class="table table-hover table-responsive">
                        <table id="log">
                            <thead>
                                <tr>
                                    <th>UID.</th>
                                    <th>Name</th>
                                    <th>Time Log</th>
                                    <th>Finger ID</th>
                                    <th>Log By</th>
                                    <th>Status</th>
                                    <th>Date Get</th>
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
