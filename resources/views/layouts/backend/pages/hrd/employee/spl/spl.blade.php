@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/dataTables.checkboxes.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/timepicker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/tempusdominus-bootstrap-4.min.css') }}">
@endsection

@push('script')
{{-- <script src="{{ asset('/assets/js/datatable/datatable-extension/dataTables.checkboxes.min.js') }}"></script> --}}
<script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-time-picker/moment.min.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-time-picker/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-time-picker/tempusdominus-bootstrap-4.min.js') }}"></script>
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
        $.fn.DataTable.ext.errMode = 'throw';

        var active = $('#active').val();
        var division = $('#division').val();
        var table = $('#spl').DataTable({
            dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            deferRender: true,
            processing: true,
            orderable: true,
            serverSide: true,
            autoWidth: true,
            ajax: {
                url: "{{ route('spl.index') }}",
                type: "GET",
                data: function(d){
                    d.active = active;
                    d.division = division;
                    return d
                }
            },
            buttons: [{
                    extend: 'copyHtml5',
                    text: '<i class="fa fa-clipboard"></i>',
                    title: 'Data SPL',
                    titleAttr: 'Copy Clipboard',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fa fa-file-pdf-o"></i>',
                    title: 'Data SPL',
                    titleAttr: 'Export PDF',
                    className: '',
                    exportOptions: {
                        columns: ':visible'
                    },
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel-o"></i>',
                    title: 'Data SPL',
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
                @can('view spladmin')
                    {
                        text: '<i class="fa fa-eye"></i> View All',
                        className: '',
                        action: function ( e, dt, node, config )
                            {
                                // console.log('sucess');
                                window.location = '{{ route("spl.spldept") }}';
                            }
                    },
                @endcan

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
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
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
                    data: 'create_date',
                    name: 'create_date',
                },
                {
                    data: 'spl_start',
                    name: 'spl_start',
                },
                {
                    data: 'spl_end',
                    name: 'spl_end',
                },
                {
                    data: 'jumlah_jam',
                    name: 'jumlah_jam',
                },
                {
                    data: 'kabag',
                    name: 'kabag',
                    render: function (data, type, row) {
                        if (row.kabag == 2) {
                            return '<span class="badge badge-primary"> Approved </span>';
                        } else if (row.kabag == 1) {
                            return '<span class="badge badge-danger"> Rejected </span>';
                        } else {
                            return '<span class="badge badge-warning"> Check </span>';
                        }
                    }
                },
                {
                    data: 'manager',
                    name: 'manager',
                    render: function (data, type, row) {
                        if (row.manager == 2) {
                            return '<span class="badge badge-primary"> Approved </span>';
                        } else if (row.manager == 1) {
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
                    data: 'spl_type',
                    name: 'spl_type',
                    render: function (data, type, row) {
                        if (row.spl_type == 0) {
                            return '<span class="badge badge-info"> OT </span>';
                        } else {
                            return '<span class="badge badge-danger"> OD </span>';
                        }
                    }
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
                @can('edit spl')
                {
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                }
                @endcan
            ],
        });

        $('#active').on('change', function(selected) {
            active = $('#active').val();
            $('#spl').DataTable().ajax.reload()
        });

        $('#division').on('change', function(selected) {
            division = $('#division').val();
            $('#spl').DataTable().ajax.reload()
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
<script type="text/javascript">

    function updateDataTableSelectAllCtrl(table) {
        var $table = table.table().node();
        var $chkbox_all = $('tbody input[type="checkbox"]', $table);
        var $chkbox_checked = $('tbody input[type="checkbox"]:checked', $table);
        var chkbox_select_all = $('thead input[name="select_all"]', $table).get(0);

        // If none of the checkboxes are checked
        if ($chkbox_checked.length === 0) {
            chkbox_select_all.checked = false;
            if ('indeterminate' in chkbox_select_all) {
                chkbox_select_all.indeterminate = false;
            }

            // If all of the checkboxes are checked
        } else if ($chkbox_checked.length === $chkbox_all.length) {
            chkbox_select_all.checked = true;
            if ('indeterminate' in chkbox_select_all) {
                chkbox_select_all.indeterminate = false;
            }

            // If some of the checkboxes are checked
        } else {
            chkbox_select_all.checked = true;
            if ('indeterminate' in chkbox_select_all) {
                chkbox_select_all.indeterminate = true;
            }
        }
    }

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        var rows_selected = [];
        var check2 = $('#check2').val();
        var table_spl = $('#table_spl').DataTable({
            language: {
                processing: "<img src={{asset('/assets/images/dashboard/tree.gif')}}><br> Loading ..."
            },
            processing: false,
            serverSide: true,
            aLengthMenu: [
                [ 10, 50, -1],
                [ 10, 50, "All"]
            ],
            ajax: {
                url: "{{ route('spl.getlist') }}",
                type: "GET",
                data: function(d){
                    d.check2 = check2;
                    // console.log(d);
                    return d
                }
            },
            columns: [
                {
                    targets: 0,
                    data:'spl_id',
                    name:'spl_id',
                    orderable:false,
                    searchable:false,
                    className:'dt-body-center',
                    render: function (data, type, row) {
                        return "<input name='spl_id[]' value='"+row.spl_id+"' type='checkbox'>";
                    }

                },
                {
                    data: 'nik',
                    name: 'nik',
                    className: 'text-left',
                    sort:"string",
                },
                {
                    data: 'name',
                    name: 'name',
                    className: 'text-left',
                    sort:"string",
                },
                {
                    data: 'divisi',
                    name: 'divisi',
                    orderable:false,
                    searchable:false,
                },
                // {
                //     data: 'department',
                //     name: 'department',
                //     className: 'text-left',
                //     orderable: false,
                // },
                {
                    targets: 4,
                    data: 'jam_awal',
                    name: 'jam_awal',
                    orderable: false,
                },
                {
                    data: 'jam_akhir',
                    name: 'jam_akhir',
                    orderable: false,
                },
                {
                    data: 'ket',
                    name: 'ket',
                    className: 'text-left',
                    orderable: false,
                },
            ],
            select: {
                style: 'multi'
            },
            'rowCallback': function (row, data, dataIndex) {
                // Get row ID
                var rowId = data.id;
                // If row ID is in the list of selected row IDs
                if ($.inArray(rowId, rows_selected) !== -1) {
                    $(row).find('input[type="checkbox"]').prop('checked', true);
                    $(row).addClass('selected');
                }
            },
            "initComplete": function(){
                $("#table_spl").show();
            }
        });

        // Handle click on checkbox
        $('#table_spl tbody').on('click', 'input[type="checkbox"]', function (e) {
            var $row = $(this).closest('tr');

            // Get row data
            var data = table_spl.row($row).data();
            // Get row ID
            var rowId = data.id;

            // Determine whether row ID is in the list of selected row IDs
            var index = $.inArray(rowId, rows_selected);

            // If checkbox is checked and row ID is not in list of selected row IDs
            if (this.checked && index === -1) {
                rows_selected.push(rowId);

                // Otherwise, if checkbox is not checked and row ID is in list of selected row IDs
            } else if (!this.checked && index !== -1) {
                rows_selected.splice(index, 1);
            }

            if (this.checked && index === -1) {
                $row.addClass('selected');
                var indexed = data.id;

                $('#keterangan_'+indexed+'').attr('required', 'true');
                $('#jam_awal_'+indexed+'').attr('required', 'true');
                $('#jam_akhir_'+indexed+'').attr('required', 'true');
            } else {
                $row.removeClass('selected');
                var index_remove = data.id;

                $('#keterangan_'+index_remove+'').removeClass('required').removeAttr('required');
                $('#jam_awal_'+index_remove+'').removeClass('required').removeAttr('required');
                $('#jam_akhir_'+index_remove+'').removeClass('required').removeAttr('required');
            }

            // Update state of "Select all" control
            updateDataTableSelectAllCtrl(table_spl);

            // Prevent click event from propagating to parent
            e.stopPropagation();
        });

        // Handle click on table cells with checkboxes
        $('#table_spl').on('click', 'tbody td, thead th:first-child', function (e) {
            $(this).parent().find('input[type="checkbox"]').trigger('click');
        });

        $('thead input[name="select_all"]', table_spl.table().container()).on('click', function (e) {
            if (this.checked) {
                $('#table_spl tbody input[type="checkbox"]:not(:checked)').trigger('click');
            } else {
                $('#table_spl tbody input[type="checkbox"]:checked').trigger('click');
            }
            // Prevent click event from propagating to parent
            e.stopPropagation();
        });

        // Handle table draw event
        table_spl.on('draw', function () {
            // Update state of "Select all" control
            updateDataTableSelectAllCtrl(table_spl);
        });

        $('#form_spl').on('submit', function (e) {
            var form = this;

            // Iterate over all selected checkboxes
            $.each(rows_selected, function (index, rowId) {
                // Create a hidden element
                $(form).append(
                    $('<input>')
                    .attr('type', 'hidden')
                    .attr('name', 'id[]')
                    .val(rowId)
                );
            });
        });

        $('#check2').on('change', function(selected) {
            check2 = $('#check2').val();
            // console.log(check2);
            $('#table_spl').DataTable().ajax.reload()
        });
    });
</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Surat Perintah Lembur</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('create spl')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('spl.create') }}" method="POST" novalidate="">
                @csrf
                @include('layouts.backend.pages.hrd.employee.spl.partials.form-control-spl', ['submit' => 'Create'])
            </form>
        </div>
        @endcan

        @can('view spl')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>List of SPL</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-2">
                            <div class="mb-3">
                                <label class="form-label">SPL Status</label>
                                <select name="active" id="active" class="form-control js-example-basic-single"
                                    required>
                                    <option value="" selected>All</option>
                                    <option value="0" >Check</option>
                                    <option value="1" >Rejected</option>
                                    <option value="2" >Approved</option>
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Is required</div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Divisi</label>
                                <select name="division" id="division" class="form-control js-example-basic-single" required>
                                    <option value="0">All Divisi !</option>
                                    @foreach ($divisi as $item)
                                    <option value="{{$item->id}}">{{ $item->nama_divisions }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Is required</div>
                            </div>
                        </div>
                        <div class="table table-hover table-responsive">
                            <table id="spl">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Name</th>
                                        <th>Division</th>
                                        <th>SPL Date</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Jumlah Jam</th>
                                        <th>Kabag</th>
                                        <th>Manager</th>
                                        <th>Status</th>
                                        <th>SPL Type</th>
                                        <th>Active</th>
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
