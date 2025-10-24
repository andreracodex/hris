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

        var check = $('#check').val();
        var check2 = $('#check2').val();
        var table = $('#benefit').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: {
                url : "{{ route('benefit.index') }}",
                type: "GET",
                data: function(d){
                    d.check = check;
                    d.check2 = check2;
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
                //     name: 'DT_RowIndex',
                //     orderable: false,
                //     searchable: false,
                // },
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
                    data: 'payment',
                    name: 'payment',
                    render: function (data, type, row) {
                        if(row.payment == 1) {
                            return '<span class="badge badge-primary"> Auto </span>';
                        }else if(row.payment == 2){
                            return '<span class="badge badge-warning"> Manual </span>';
                        }else if(row.payment == 3){
                            return '<span class="badge badge-danger"> Pilar </span>'
                        }else{
                            return '<span class="badge badge-danger"> Non Opsi </span>'
                        }
                    }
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
                        if(row.gapok == 0) {
                            return '-';
                        }else{
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                {
                    data: 'tunjangan',
                    name: 'tunjangan',
                    render: function (data, type, row) {
                        if(row.tunjangan == 0) {
                            return '-';
                        }else{
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                @endcan
                {
                    data: 'tabungan_koperasi',
                    name: 'tabungan_koperasi',
                    render: function (data, type, row) {
                        if(row.tabungan_koperasi == 0) {
                            return '-';
                        }else{
                            var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ').display(data);
                            return datas;
                        }
                    }
                },
                {
                    data: 'is_active',
                    name: 'is_active',
                    render: function (data, type, row) {
                        if(row.is_active == 1) {
                            return '<span class="badge badge-primary"> Active </span>';
                        }else{
                            return '<span class="badge badge-danger"> Not Active </span>';
                        }
                    }
                },
                @can('edit benefit')
                {
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                }
                @endcan
            ],
        });
        
        $('#check').on('change', function(selected) {
            check = $('#check').val();
            $('#benefit').DataTable().ajax.reload()
        });

        $('#check2').on('change', function(selected) {
            check2 = $('#check2').val();
            $('#benefit').DataTable().ajax.reload()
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
                <h3>Benefit and Taxes</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">

        @can('view benefit')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of Employee Benefits</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="check" id="check" class="form-control js-example-basic-single"
                                    required>
                                    @can('view benefitmanual')
                                        <option value="0" >All</option>
                                        {{-- <option value="3" >Pilar</option> --}}
                                        <option value="2" >Manual</option>    
                                    @endcan
                                        <option value="1" selected>Auto</option>
                                    
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Status Check</label>
                                <select name="check2" id="check2" class="form-control js-example-basic-single"
                                    required>
                                    @can('view benefitmanual')
                                        <option value="0" >All</option>
                                    @endcan
                                        <option value="1" >Active</option>
                                        <option value="2" >Non Active</option>    
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="table table-hover table-responsive">
                        <table id="benefit">
                            <thead>
                                <tr>
                                    <th width="8px;">ID.</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Payment</th>
                                    <th>Cost Center</th>
                                    <th>Bank</th>
                                    @can('view gaji')
                                    <th>Gapok</th>
                                    <th>Tunjangan</th>
                                    @endcan
                                    <th>Potongan (Tabungan)</th>
                                    <th>Active</th>
                                    @can('edit benefit')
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
