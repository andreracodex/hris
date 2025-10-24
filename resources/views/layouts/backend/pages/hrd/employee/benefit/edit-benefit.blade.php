@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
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
<script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('/assets/js/form-validation-custom.js') }}"></script>
<script type="text/javascript">
    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table = $('#benefit').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: "{{ route('benefit.index') }}",
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data Pegawai',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data Pegawai',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data Pegawai',
                    titleAttr: 'Export Excel',
                    className: '',
                    exportOptions: {
                        columns: [1, 2]
                    },
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i>',
                    title: 'Data Pegawai',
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
                    data: 'nik',
                    name: 'nik'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'payment',
                    name: 'payment'
                },
                {
                    data: 'costing',
                    name: 'costing'
                },
                {
                    data: 'bank',
                    name: 'bank'
                },
                @can('view gaji')
                {
                    data: 'gapok',
                    name: 'gapok',
                    render: function (data, type, row) {
                        if (row.gapok === 0) {
                            return '-';
                        } else {
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                {
                    data: 'tunjangan',
                    name: 'tunjangan',
                    render: function (data, type, row) {
                        if (row.tunjangan === 0) {
                            return '-';
                        } else {
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                @endcan
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function (data, type, row) {
                        if (row.is_active === 1) {
                            return '<span class="badge badge-primary"> Active </span>';
                        } else {
                            return '<span class="badge badge-warning"> Not Active </span>';
                        }
                    }
                },
                @can('action benefit') {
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
    });
    $(function () {
        'use strict';
        window.addEventListener('load', function () {
            var Privileges = jQuery('#status_pernikahan');
            var select = this.value;

            Privileges.change(function () {
                if ($(this).val() == '0' | $(this).val() == null) {
                    $('#jumlah_anak').hide();
                } else if($(this).val() == '1') {
                    $('#jumlah_anak').show();
                }else{
                    $('#jumlah_anak').hide(); // hide div if value is not "1"
                }
            });
        }, false);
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
                <h3>Benefit and Taxes</h3>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('edit benefit')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('benefit.update', 'ben') }}" method="POST"
                novalidate="">
                @csrf
                @method('PUT')
                @include('layouts.backend.pages.hrd.employee.benefit.partials.form-control-benefit', ['submit' => 'Update'])
            </form>
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
