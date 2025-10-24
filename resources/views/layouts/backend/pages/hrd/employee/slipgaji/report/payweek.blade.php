@extends('layouts.backend.base')
@section('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/daterange-picker.css') }}">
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
    <script src="{{ asset('/assets/js/datepicker/daterange-picker/moment.min.js') }}"></script>
    <script src="{{ asset('/assets/js/datepicker/daterange-picker/daterangepicker.js') }}"></script>
    <script src="{{ asset('/assets/js/datepicker/daterange-picker/daterange-picker.custom.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.fn.dataTable.ext.errMode = 'throw';

            function cb(start, end) {
                $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            }

            var range = $('#reportrange').val();
            var check = $('#check').val();

            var table = $('#benefit_auto').DataTable({
                dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                deferRender: true,
                processing: true,
                serverSide: true,
                autoWidth: true,
                ajax: {
                    url: "{{ route('reportdivision.index') }}",
                    type: "GET",
                    data: function(d) {
                        d.range = range;
                        d.check = check;
                        return d
                    }
                },
                buttons: [{
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-clipboard"></i>',
                        title: 'Data Weekly',
                        titleAttr: 'Copy Clipboard',
                        className: '',
                        exportOptions: {
                            columns: ':visible'
                        },
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa fa-file-pdf-o"></i>',
                        title: 'Data Weekly',
                        titleAttr: 'Export PDF',
                        className: '',
                        exportOptions: {
                            columns: ':visible'
                        },
                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i>',
                        title: 'Data Weekly',
                        titleAttr: 'Export Excel',
                        className: '',
                        exportOptions: {
                            columns: ':visible'
                        },
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        title: 'Data Weekly',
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
                    processing: "<img src={{ asset('/assets/images/dashboard/tree.gif') }}><br> Loading ..."
                },
                columns: [{
                        data: 'nama',
                        name: 'nama'
                    },
                    {
                        data: 'divisi',
                        name: 'divisi'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            if (row.status == 1) {
                                return '<span class="badge badge-primary"> Auto </span>';
                            } else {
                                return '<span class="badge badge-warning"> Manual </span>';;
                            }
                        }
                    },
                    {
                        data: 'gaji_pokok',
                        name: 'gaji_pokok',
                        render: function(data, type, row) {
                            if (row.gaji_pokok == 0) {
                                return '-';
                            }else if(row.status == 2){
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                    .display(data);
                                return datas;
                            }
                        }
                    }, {
                        data: 'gaji_tunjangan',
                        name: 'gaji_tunjangan',
                        render: function(data, type, row) {
                            if (row.gaji_tunjangan == 0) {
                                return '-';
                            }else if(row.status == 2){
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                    .display(data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'L1',
                        name: 'L1'
                    },
                    {
                        data: 'amount_l1',
                        name: 'amount_l1',
                        render: function(data, type, row) {
                            if (row.amount_l1 == 0) {
                                return '-';
                            }else if(row.status == 2){
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                    .display(
                                        data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'L2',
                        name: 'L2'
                    },
                    {
                        data: 'amount_l2',
                        name: 'amount_l2',
                        render: function(data, type, row) {
                            if (row.total == 0) {
                                return '-';
                            }else if(row.status == 2){
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                    .display(
                                        data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'potongan_jam',
                        name: 'potongan_jam',
                        render: function(data, type, row) {
                            if (row.potongan_jam >= 0) {
                                return 0;
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, ).display(
                                    data / 60);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'amount_potongan_jam',
                        name: 'amount_potongan_jam',
                        render: function(data, type, row) {
                            if (row.amount_potongan_jam == 0) {
                                return '-';
                            }else if (row.potongan_jam >= 0) {
                                return '-';
                            }else if(row.status == 2){
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                    .display(
                                        data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'potongan_hari',
                        name: 'potongan_hari'
                    },
                    {
                        data: 'amount_potongan_hari',
                        name: 'amount_potongan_hari',
                        render: function(data, type, row) {
                            if (row.amount_potongan_hari == 0) {
                                return '-';
                            }else if(row.status == 2){
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                    .display(
                                        data);
                                return datas;
                            }
                        }
                    },

                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ? i.replace(/[\Rp ,]/g, '') * 1 : typeof i ===
                            'number' ? i : 0;
                    };

                    // Total over this page
            
                        Gapok_all = api
                            .column(3, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        Tunjangan_all = api
                            .column(4, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        L1_all = api
                            .column(5, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        L1_sum_all = api
                            .column(6, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        L2_all = api
                            .column(7, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        L2_sum_all = api
                            .column(8, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        Jam_all = api
                            .column(9, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                        Jam_sum_all = api
                            .column(10, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);


                        Hari_all = api
                            .column(11, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);
                        
                        Hari_sum_all = api
                            .column(12, {
                                page: 'current'
                            })
                            .data()
                            .reduce(function(a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                    const formatter = new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'IDR',

                    });

                    $(api.column(3).footer()).html('<span class="badge badge-primary">' + formatter
                        .format(Gapok_all) + '</span>');
                    $(api.column(4).footer()).html('<span class="badge badge-primary">' + formatter
                        .format(Tunjangan_all) + '</span>');

                    $(api.column(5).footer()).html('<span class="badge badge-danger">' + L1_all + '</span>');
                    $(api.column(6).footer()).html('<span class="badge badge-primary">' + formatter
                    .format(L1_sum_all) + '</span>');

                    $(api.column(7).footer()).html('<span class="badge badge-danger">' + L2_all + '</span>');
                    $(api.column(8).footer()).html('<span class="badge badge-primary">' + formatter
                    .format(L2_sum_all) + '</span>');

                    $(api.column(9).footer()).html('<span class="badge badge-danger">' + Jam_all + '</span>');
                    $(api.column(10).footer()).html('<span class="badge badge-primary">' + formatter
                    .format(Jam_sum_all) + '</span>');

                    $(api.column(11).footer()).html('<span class="badge badge-danger">' + Hari_all + '</span>');
                    $(api.column(12).footer()).html('<span class="badge badge-primary">' + formatter
                    .format(Hari_sum_all) + '</span>');
                    
                },
            });

            @can('view manualbenefit')
                var table2 = $('#benefit_manual').DataTable({
                    dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    deferRender: true,
                    processing: true,
                    serverSide: true,
                    autoWidth: true,
                    ajax: {
                        url: "{{ route('reportdivision.index') }}",
                        type: "GET",
                        data: function(d) {
                            d.range = range;
                            d.check = check;
                            return d
                        }
                    },
                    buttons: [{
                            extend: 'copyHtml5',
                            text: '<i class="fa fa-clipboard"></i>',
                            title: 'Data Weekly',
                            titleAttr: 'Copy Clipboard',
                            className: '',
                            exportOptions: {
                                columns: ':visible'
                            },
                        },
                        {
                            extend: 'pdfHtml5',
                            text: '<i class="fa fa-file-pdf-o"></i>',
                            title: 'Data Weekly',
                            titleAttr: 'Export PDF',
                            className: '',
                            exportOptions: {
                                columns: ':visible'
                            },
                        },
                        {
                            extend: 'excelHtml5',
                            text: '<i class="fa fa-file-excel-o"></i>',
                            title: 'Data Weekly',
                            titleAttr: 'Export Excel',
                            className: '',
                            exportOptions: {
                                columns: ':visible'
                            },
                        },
                        {
                            extend: 'print',
                            text: '<i class="fa fa-print"></i>',
                            title: 'Data Weekly',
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
                        processing: "<img src={{ asset('/assets/images/dashboard/tree.gif') }}><br> Loading ..."
                    },
                    columns: [{
                            data: 'nama',
                            name: 'nama'
                        },
                        {
                            data: 'divisi',
                            name: 'divisi'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            render: function(data, type, row) {
                                if (row.status == 1) {
                                    return '<span class="badge badge-primary"> Auto </span>';
                                } else {
                                    return '<span class="badge badge-warning"> Manual </span>';;
                                }
                            }
                        },
                        {
                            data: 'gaji_pokok',
                            name: 'gaji_pokok',
                            render: function(data, type, row) {
                                if (row.gaji_pokok == 0) {
                                    return '-';
                                } else {
                                    var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                        .display(data);
                                    return datas;
                                }
                            }
                        }, {
                            data: 'gaji_tunjangan',
                            name: 'gaji_tunjangan',
                            render: function(data, type, row) {
                                if (row.gaji_tunjangan == 0) {
                                    return '-';
                                } else {
                                    var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                        .display(data);
                                    return datas;
                                }
                            }
                        },
                        {
                            data: 'L1',
                            name: 'L1'
                        },
                        {
                            data: 'amount_l1',
                            name: 'amount_l1',
                            render: function(data, type, row) {
                                if (row.amount_l1 == 0) {
                                    return '-';
                                } else {
                                    var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                        .display(
                                            data);
                                    return datas;
                                }
                            }
                        },
                        {
                            data: 'L2',
                            name: 'L2'
                        },
                        {
                            data: 'amount_l2',
                            name: 'amount_l2',
                            render: function(data, type, row) {
                                if (row.total == 0) {
                                    return '-';
                                } else {
                                    var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                        .display(
                                            data);
                                    return datas;
                                }
                            }
                        },
                        {
                            data: 'potongan_jam',
                            name: 'potongan_jam',
                            render: function(data, type, row) {
                                if (row.potongan_jam >= 0) {
                                    return 0;
                                } else {
                                    var datas = $.fn.dataTable.render.number(',', '.', 2, ).display(
                                        data / 60);
                                    return datas;
                                }
                            }
                        },
                        {
                            data: 'amount_potongan_jam',
                            name: 'amount_potongan_jam',
                            render: function(data, type, row) {
                                if (row.amount_potongan_jam == 0) {
                                    return '-';
                                }else if (row.potongan_jam >= 0) {
                                    return '-';
                                } else {
                                    var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                        .display(
                                            data);
                                    return datas;
                                }
                            }
                        },
                        {
                            data: 'potongan_hari',
                            name: 'potongan_hari'
                        },
                        {
                            data: 'amount_potongan_hari',
                            name: 'amount_potongan_hari',
                            render: function(data, type, row) {
                                if (row.amount_potongan_hari == 0) {
                                    return '-';
                                } else {
                                    var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp')
                                        .display(
                                            data);
                                    return datas;
                                }
                            }
                        },

                    ],
                    footerCallback: function(row, data, start, end, display) {
                        var api = this.api();

                        // Remove the formatting to get integer data for summation
                        var intVal = function(i) {
                            return typeof i === 'string' ? i.replace(/[\Rp ,]/g, '') * 1 : typeof i ===
                                'number' ? i : 0;
                        };

                        // Total over this page
                
                            Gapok_all = api
                                .column(3, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                            Tunjangan_all = api
                                .column(4, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                            L1_all = api
                                .column(5, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                            L1_sum_all = api
                                .column(6, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                            L2_all = api
                                .column(7, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                            L2_sum_all = api
                                .column(8, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                            Jam_all = api
                                .column(9, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                            Jam_sum_all = api
                                .column(10, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);


                            Hari_all = api
                                .column(11, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);
                            
                            Hari_sum_all = api
                                .column(12, {
                                    page: 'current'
                                })
                                .data()
                                .reduce(function(a, b) {
                                    return intVal(a) + intVal(b);
                                }, 0);

                        const formatter = new Intl.NumberFormat('en-US', {
                            style: 'currency',
                            currency: 'IDR',

                        });

                        $(api.column(3).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Gapok_all) + '</span>');
                        $(api.column(4).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Tunjangan_all) + '</span>');

                        $(api.column(5).footer()).html('<span class="badge badge-danger">' + L1_all + '</span>');
                        $(api.column(6).footer()).html('<span class="badge badge-primary">' + formatter
                        .format(L1_sum_all) + '</span>');

                        $(api.column(7).footer()).html('<span class="badge badge-danger">' + L2_all + '</span>');
                        $(api.column(8).footer()).html('<span class="badge badge-primary">' + formatter
                        .format(L2_sum_all) + '</span>');

                        $(api.column(9).footer()).html('<span class="badge badge-danger">' + Jam_all + '</span>');
                        $(api.column(10).footer()).html('<span class="badge badge-primary">' + formatter
                        .format(Jam_sum_all) + '</span>');

                        $(api.column(11).footer()).html('<span class="badge badge-danger">' + Hari_all + '</span>');
                        $(api.column(12).footer()).html('<span class="badge badge-primary">' + formatter
                        .format(Hari_sum_all) + '</span>');
                        
                    },
                });
            @endcan

            $('#reportrange').on('change', function(selected) {
                range = $('#reportrange').val();
                $('#benefit_auto').DataTable().ajax.reload()
                @can('view manualbenefit')
                    $('#benefit_manual').DataTable().ajax.reload()
                @endcan
            });

            $('#check').on('change', function(selected) {
                check = $('#check').val();
                $('#benefit_auto').DataTable().ajax.reload()
                @can('view manualbenefit')
                    $('#benefit_manual').DataTable().ajax.reload()
                @endcan
            });

            var start = moment().subtract(29, 'days');
            var end = moment();

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')]
                }
            }, cb);
            cb(start, end);
        });
    </script>
    <script type="text/javascript">
        $(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // $.fn.dataTable.ext.errMode = 'throw';

            function cb(start, end) {
                $('#reportrange2 span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            }

            var range2 = $('#reportrange2').val();
            var check2 = $('#check2').val();

            var table = $('#loan_div').DataTable({
                dom: "<'row'<'col-sm-12 col-md-6'Bl><'col-sm-12 col-md-6'f>><'row'<'col-sm-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                deferRender: true,
                processing: true,
                serverSide: true,
                autoWidth: true,
                ajax: {
                    url: "{{ route('reportdivall.index') }}",
                    type: "GET",
                    data: function(d) {
                        d.range2 = range2;
                        d.check2 = check2;
                        return d
                    }
                },
                buttons: [{
                        extend: 'copyHtml5',
                        text: '<i class="fa fa-clipboard"></i>',
                        title: 'Report Division',
                        titleAttr: 'Copy Clipboard',
                        className: '',
                        exportOptions: {
                            columns: ':visible'
                        },
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fa fa-file-pdf-o"></i>',
                        title: 'Report Division',
                        titleAttr: 'Export PDF',
                        className: '',
                        exportOptions: {
                            columns: ':visible'
                        },
                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel-o"></i>',
                        title: 'Report Division',
                        titleAttr: 'Export Excel',
                        className: '',
                        exportOptions: {
                            columns: ':visible'
                        },
                    },
                    {
                        extend: 'print',
                        text: '<i class="fa fa-print"></i>',
                        title: 'Report Division',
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
                    processing: "<img src={{ asset('/assets/images/dashboard/tree.gif') }}><br> Loading ..."
                },
                columns: [{
                        data: 'divisi',
                        name: 'divisi'
                    },
                    {
                        data: 'jumlah',
                        name: 'jumlah'
                    },
                    {
                        data: 'gaji_pokok',
                        name: 'gaji_pokok',
                        render: function(data, type, row) {
                            if (row.gaji_pokok == 0) {
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ')
                                    .display(data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'gaji_tunjangan',
                        name: 'gaji_tunjangan',
                        render: function(data, type, row) {
                            if (row.gaji_tunjangan == 0) {
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ')
                                    .display(data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'L1',
                        name: 'L1'
                    },
                    {
                        data: 'amount_l1',
                        name: 'amount_l1',
                        render: function(data, type, row) {
                            if (row.amount_l1 == 0) {
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ')
                                    .display(data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'L2',
                        name: 'L2'
                    },
                    {
                        data: 'amount_l2',
                        name: 'amount_l2',
                        render: function(data, type, row) {
                            if (row.total == 0) {
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ')
                                    .display(data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'potongan_jam',
                        name: 'potongan_jam',
                        render: function(data, type, row) {
                            if (row.potongan_jam == 0) {
                                return 0;
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, ).display(
                                    data / 60);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'amount_potongan_jam',
                        name: 'amount_potongan_jam',
                        render: function(data, type, row) {
                            if (row.amount_potongan_jam == 0) {
                                return '-';
                            } else if (row.potongan_jam >= 0) {
                                return 0;
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ')
                                    .display(data);
                                return datas;
                            }
                        }
                    },
                    {
                        data: 'potongan_hari',
                        name: 'potongan_hari'
                    },
                    {
                        data: 'amount_potongan_hari',
                        name: 'amount_potongan_hari',
                        render: function(data, type, row) {
                            if (row.amount_potongan_hari == 0) {
                                return '-';
                            } else {
                                var datas = $.fn.dataTable.render.number(',', '.', 2, 'Rp ')
                                    .display(data);
                                return datas;
                            }
                        }
                    },
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    // Remove the formatting to get integer data for summation
                    var intVal = function(i) {
                        return typeof i === 'string' ? i.replace(/[\Rp ,]/g, '') * 1 : typeof i ===
                            'number' ? i : 0;
                    };

                    // Total over this page
                    Karyawan_div = api
                        .column(1, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Gapok_div = api
                        .column(2, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Tunjangan_div = api
                        .column(3, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    L1_div = api
                        .column(4, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Sum_L1_div = api
                        .column(5, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    L2_div = api
                        .column(6, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Sum_L2_div = api
                        .column(7, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Jam = api
                        .column(8, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Sum_Jam = api
                        .column(9, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Hari = api
                        .column(10, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    Sum_Hari = api
                        .column(11, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    const formatter = new Intl.NumberFormat('en-US', {
                        style: 'currency',
                        currency: 'IDR',

                    });

                    @can('view benefitweekly')
                        $(api.column(1).footer()).html('<span class="badge badge-danger">' +
                            Karyawan_div + '</span>');
                        $(api.column(2).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Gapok_div) + '</span>');
                        $(api.column(3).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Tunjangan_div) + '</span>');

                        $(api.column(4).footer()).html('<span class="badge badge-danger">' + L1_div +
                            '</span>');
                        $(api.column(5).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Sum_L1_div) + '</span>');

                        $(api.column(6).footer()).html('<span class="badge badge-danger">' + L2_div +
                            '</span>');
                        $(api.column(7).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Sum_L2_div) + '</span>');

                        $(api.column(8).footer()).html('<span class="badge badge-danger">' + Jam +
                            '</span>');
                        $(api.column(9).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Sum_Jam) + '</span>');

                        $(api.column(10).footer()).html('<span class="badge badge-danger">' + Hari +
                            '</span>');
                        $(api.column(11).footer()).html('<span class="badge badge-primary">' + formatter
                            .format(Sum_Hari) + '</span>');
                    @endcan
                },
            });

            $('#reportrange2').on('change', function(selected) {
                range2 = $('#reportrange2').val();
                $('#loan_div').DataTable().ajax.reload()
            });

            $('#check2').on('change', function(selected) {
                check2 = $('#check2').val();
                $('#loan_div').DataTable().ajax.reload()
            });

            var start = moment().subtract(29, 'days');
            var end = moment();

            $('#reportrange2').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')]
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
                    <h3>Loan Employee <br></h3><strong></strong>
                    {{ Breadcrumbs::render() }}
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">

            <div class="col-sm-12">
                @can('view reportweekly')
                   
                        <div class="card">
                            <div class="card-header">
                                <h5>Report Weekly Period</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Range</label>
                                            <input class="form-control digits" id="reportrange" type="text">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-2">
                                        <div class="mb-2">
                                            <label class="form-label">Status Check</label>
                                            <select name="check" id="check" class="form-control js-example-basic-single"
                                                required>
                                                <option value="3">All</option>
                                                <option value="2">Manual</option>
                                                <option value="1">Auto</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                @can('view benefitauto')
                                    <div class="row">
                                        <div class="table table-hover table-responsive">
                                            <table id="benefit_auto">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Divisi</th>
                                                        <th>Status</th>
                                                        <th>Gapok</th>
                                                        <th>Tunjangan</th>


                                                        {{-- Lembur --}}
                                                        <th>L1</th>
                                                        <th>Sum L1</th>
                                                        {{-- Lembur L2 --}}
                                                        <th>L2</th>
                                                        <th>Sum L2</th>

                                                        {{-- Potongan Jam --}}
                                                        <th>Potongan Jam</th>
                                                        <th>Sum Jam</th>

                                                        {{-- Potongan Hari --}}
                                                        <th>Potongan Hari</th>
                                                        <th>Sum Hari</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot align="right">
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Total:</th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                @endcan
                                @can('view benefitmanual')
                                    <div class="row">
                                        <div class="table table-hover table-responsive">
                                            <table id="benefit_manual">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Divisi</th>
                                                        <th>Status</th>
                                                        <th>Gapok</th>
                                                        <th>Tunjangan</th>


                                                        {{-- Lembur --}}
                                                        <th>L1</th>
                                                        <th>Sum L1</th>
                                                        {{-- Lembur L2 --}}
                                                        <th>L2</th>
                                                        <th>Sum L2</th>

                                                        {{-- Potongan Jam --}}
                                                        <th>Potongan Jam</th>
                                                        <th>Sum Jam</th>

                                                        {{-- Potongan Hari --}}
                                                        <th>Potongan Hari</th>
                                                        <th>Sum Hari</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot align="right">
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Total:</th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    
                @endcan

                @can('view reportdivision')
                    <div class="card">
                        <div class="card-header">
                            <h5>Report Division Period</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Range</label>
                                        <input class="form-control digits" id="reportrange2" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="table table-hover table-responsive">
                                    <table id="loan_div">
                                        <thead>
                                            <tr>
                                                <th>Divisi</th>
                                                <th>Jumlah</th>
                                                <th>Gaji Pokok</th>
                                                <th>Gaji Tunjangan</th>
                                                <th>L1</th>
                                                <th>Amount L1</th>
                                                <th>L2</th>
                                                <th>Amount L2</th>
                                                <th>Potongan Jam</th>
                                                <th>Amount Potongan Jam</th>
                                                <th>Potongan Hari</th>
                                                <th>Amount Potongan Hari</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot align="right">
                                            <tr>
                                                <th></th>
                                                <th colspan="1" style="text-align:right">Total:</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endcan
            </div>

        </div>
    </div>
    <!-- Container-fluid Ends-->

@endsection
