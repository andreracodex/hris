@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/timepicker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/tempusdominus-bootstrap-4.min.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/datepicker/date-time-picker/moment.min.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-time-picker/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-time-picker/tempusdominus-bootstrap-4.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('/assets/js/form-validation-custom.js') }}"></script>
<script type="text/javascript">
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
    $(function tanggalend() {
        var tanggalend = $("#tgl_end").val();
        var dateFormat = "DD/MM/YYYY HH:mm:ss";
        $('#tanggalend').datetimepicker({
            locale: 'id',
            format: dateFormat,
            date: tanggalend,
        });
    });
    $(function tanggalstart() {
        var tanggalstart = $("#tgl_start").val();
        var dateFormat2 = "DD/MM/YYYY HH:mm:ss";
        $('#tanggalstart').datetimepicker({
            locale: 'id',
            format: dateFormat2,
            date: tanggalstart,
        });
    });
</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Edit Training</h3>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('edit training')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('training.update', 'train') }}" enctype="multipart/form-data" method="POST" novalidate="">
                @csrf
                @method('PUT')
                @include('layouts.backend.pages.hrd.training.training.partials.form-control-training',  ['submit' => 'Update'])
            </form>
        </div>
        @endcan
    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
