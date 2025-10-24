@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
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

        function updateDataTableSelectAllCtrl(table) {
            var active = $('#active').val();
        }

        var active = $('#active').val();
        var table = $('#division').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            orderable: true,
            serverSide: true,
            autoWidth: true,
            ajax: {
                url: "{{ route('division.index') }}",
                type: "GET",
                data: function(d){
                    d.active = active;
                    return d
                }
            },
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data Division',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Division',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Division',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Division',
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
            select: true,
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
                    data: 'nama_department',
                    name: 'nama_department'
                },
                {
                    data: 'nama_divisions',
                    name: 'nama_divisions'
                },
                {
                    data: 'cost_center_code',
                    name: 'cost_center_code'
                },
                {
                    data: 'group_pm',
                    name: 'group_pm'
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function (data, type, row) {
                        if (row.is_active == 1) {
                            return '<span class="badge badge-success"> Active </span>';
                        } else {
                            return '<span class="badge badge-danger"> Not Active </span>';
                        }
                    }
                },
                @can('edit division')
                {
                    data: 'action',
                    name: 'action',
                    searchable:false,
                    orderable:false
                }
                @endcan
            ],
        });

        $('#active').on('change', function(selected) {
            active = $('#active').val();
            $('#division').DataTable().ajax.reload()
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
                <h3>Division</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('create division')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('division.create') }}" method="POST" novalidate="">
                @csrf
                @include('layouts.backend.pages.hrd.department.division.partials.form-control-division',  ['submit' => 'Create'])
            </form>
        </div>
        @endcan

        @can('view division')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of Division</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Is Active</label>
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
                            <table id="division">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Department</th>
                                        <th>Nama Divisi</th>
                                        <th>Cost Center</th>
                                        <th>Group PM</th>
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
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
