@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/cropper.min.css') }}">
<style type="text/css">
    #image {
        display: block;
        max-width: 100%;
    }
    .preview {
        overflow: hidden;
        width: 160px;
        height: 160px;
        margin: 10px;
        border: 1px solid red;
        border-radius: 50%;
    }
    .modal-lg{
        margin-top: 10%;
        max-width: 1000px !important;
    }
    .cropper-view-box,
    .cropper-face {
        border-radius: 50%;
    }
</style>
@endsection

@push('script')
<script src="{{ asset('/assets/js/sweet-alert/sweetalert2.js') }}"></script>
<script src="{{ asset('/assets/js/crop/cropper.min.js') }}"></script>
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
<script src="{{ asset('/assets/js/form-wizard/form-wizard-three.js') }}"></script>
<script src="{{ asset('/assets/js/form-wizard/jquery.backstretch.min.js') }}"></script>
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
        $.fn.DataTable.ext.errMode = 'throw';
        
        var check = $('#check').val();
        var check2 = $('#check2').val();
        var table = $('#employee').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            serverSide: true,
            autoWidth: true,
            ajax: {
                url : "{{ route('employee.index') }}",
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
            columnDefs: [
                {
                    targets: 1, // your case first column
                    className: "text-center",
                    width: "4%"
                },
            ],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                },
                {
                    data:'finger',
                    name:'finger'
                },
                {
                    data: 'path',
                    name: 'path',
                    render: function( data, type, row ) {
                        if (row.path === null) {
                            return "<img src='assets/images/user/default.jpg' height=\"50\" align=\"center\" valign=\"middle\" style=\"border-radius:50%; text-align:center; \"/>";
                        }else{
                            return "<img src=\"" + data + "\" height=\"50\" align=\"center\" valign=\"middle\" style=\"border-radius:50%; text-align:center; \"/>";
                        }

                    },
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
                    data: 'divisi',
                    name: 'divisi'
                },
                {
                    data: 'fk_jadwal',
                    name: 'fk_jadwal',
                    render: function (data, type, row) {
                        if(row.fk_jadwal == 2) {
                            return '<span class="badge badge-danger"> Shift </span>';
                        }else if(row.fk_jadwal == 1) {
                            return '<span class="badge badge-primary"> Non Shift </span>';
                        }else{
                            return '<span class="badge badge-info"> None </span>';
                        }
                    }
                },
                {
                    data: 'is_pegawai_tetap',
                    name: 'is_pegawai_tetap',
                    render: function (data, type, row) {
                        if(row.is_pegawai_tetap == 0) {
                            return '<span class="badge badge-warning"> Contract </span>';
                        }else if(row.is_pegawai_tetap == 1) {
                            return '<span class="badge badge-success"> Tetap </span>';
                        }else{
                            return '<span class="badge badge-info"> None </span>';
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
                {
                    data: 'bm_os',
                    name: 'bm_os',
                    render: function (data, type, row) {
                        if(row.bm_os == 0) {
                            return '<span class="badge badge-info"> None </span>';
                        }else if (row.bm_os == 1){
                            return '<span class="badge badge-primary"> BM </span>';
                        }else{
                            return '<span class="badge badge-success"> OS </span>';
                        }
                    }
                },
                @can('edit employee') {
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
            // console.log(check);
            $('#employee').DataTable().ajax.reload()
        });

        $('#check2').on('change', function(selected) {
            check2 = $('#check2').val();
            // console.log(check2);
            $('#employee').DataTable().ajax.reload()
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
            var Status = jQuery('#is_pegawai_tetap');
            var select = this.value;
            $('#hiddenstatus').hide();
            Status.change(function () {
                if ($(this).val() == '0' || $(this).val() == null) {
                    $('#hiddenstart').show();
                    $('#hiddenend').show();
                    $('#hiddenstatus').hide();
                } else {
                    $('#hiddenstart').hide();
                    $('#hiddenend').hide();
                    $('#hiddenstatus').show();
                }
            });
        }, false);
    });
    $(function () {
        $('#tanggal_lahir').datepicker({
            language: 'id',
            todayHighlight: true,
            autoclose: true,
        });
        $('#start_contract').datepicker({
            language: 'id',
            todayHighlight: true,
            autoclose: true,
        });
        $('#end_contract').datepicker({
            language: 'id',
            todayHighlight: true,
            autoclose: true,
        });
        $('#date_permanen').datepicker({
            language: 'id',
            todayHighlight: true,
            autoclose: true,
        });
    });

    var $modal = $('#modal');
    var image = document.getElementById('image');
    var cropper;
    $("body").on("change", ".image", function (e) {
        var files = e.target.files;
        var done = function (url) {
            image.src = url;
            $modal.modal('show');
        };
        var reader;
        var file;
        var url;
        if (files && files.length > 0) {
            file = files[0];
            if (URL) {
                done(URL.createObjectURL(file));
            } else if (FileReader) {
                reader = new FileReader();
                reader.onload = function (e) {
                    done(reader.result);
                };
                reader.readAsDataURL(file);
            }
        }
    });
    $modal.on('shown.bs.modal', function () {
        cropper = new Cropper(image, {
            aspectRatio: 1,
            viewMode: 3,
            preview: '.preview'
        });
    }).on('hidden.bs.modal', function () {
        cropper.destroy();
        cropper = null;
    });
    $("#crop").click(function () {
        canvas = cropper.getCroppedCanvas({
            width: 160,
            height: 160,
        });
        canvas.toBlob(function (blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = function () {
                var base64data = reader.result;
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('employee.upload') }}",
                    data: {
                        '_token': $('meta[name="_token"]').attr('content'),
                        'image': base64data
                    },
                    success: function (data) {
                        // console.log(data);
                        $modal.modal('hide');
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'Your crop has been saved',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                });
            }
        });
    });
    $("#close").click(function () {
        $("#modal").modal('hide');
    });
    $("#exit").click(function () {
        $("#modal").modal('hide');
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
                <h3>Employee</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('create employee')
        <form class="f1 needs-validation" enctype="multipart/form-data" action="{{ route('employee.create') }}" method="POST" novalidate="">
            @csrf
            @include('layouts.backend.pages.hrd.employee.manage.partials.form-control-emp-list', ['submit' => 'Create'])
        </form>
        @endcan

        @can('view employee')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of Employee</h5>
                </div>
                <div class="card-body">
                    <div class="class row">
                        <div class="col-sm-12 col-md-2">
                            <div class="mb-2">
                                <label class="form-label">Status Check</label>
                                <select name="check" id="check" class="form-control js-example-basic-single"
                                    required>
                                        <option value="2" >All</option>
                                        <option value="1" >Active</option>
                                        <option value="0" >Not Active</option>    
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Divisi</label>
                                <select name="check2" id="check2" class="form-control js-example-basic-single"
                                    required>
                                    <option value="0">All Divisi !</option>
                                    @foreach ($divisi as $item)
                                    <option value="{{$item->id}}">{{ $item->nama_divisions }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="table table-hover table-responsive">
                        <table id="employee">
                            <thead>
                                <tr>
                                    <th width="8px;">No</th>
                                    <th width="8px;">FID</th>
                                    <th>Foto</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Departments</th>
                                    <th>Divisi</th>
                                    <th>Group</th>
                                    <th>Tetap</th>
                                    <th>Active</th>
                                    <th>Admin</th>
                                    @can('edit employee')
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
