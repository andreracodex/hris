@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-clockpicker.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-datepicker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/bootstrap-datepicker.id.min.js') }}"></script>
<script src="{{ asset('/assets/js/time-picker/bootstrap-clockpicker.min.js') }}"></script>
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
    $(function (){
        var spl_create_date = document.getElementById("spl_create_date").value;

        if(spl_create_date == null || spl_create_date == ""){
            spl_create_date = '';
        }else{
            var datearray = spl_create_date.split("/");
            var spl_create_date = datearray[0] + '/' + datearray[1] + '/' + datearray[2];
        }

        $('#spl_create_date').datepicker({
            language: 'id',
            // startDate: spl_create_date,
            todayHighlight: true,
            autoclose: true,
        });
    });
    var input = $('#spl_start');
    var input2 = $('#spl_end');
    input.clockpicker({
        autoclose: true,
        twelvehour: false,
    });

    input2.clockpicker({
        autoclose: true,
        twelvehour: false,
    });


    // Manual operations
    $('#spl_start').click(function(e){
        // Have to stop propagation here
        e.stopPropagation();
        input.clockpicker('show')
                .clockpicker('toggleView', 'minutes');
    });
    $('#spl_end').click(function(e){
        // Have to stop propagation here
        e.stopPropagation();
        input2.clockpicker('show')
                .clockpicker('toggleView', 'minutes');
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
                <h3>Surat Perintah Lembur</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('edit spl')
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h5>Edit Surat Perintah Lembur ({{$user->name}})</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('spl.edit', 'spl') }}" method="POST" class="needs-validation" novalidate="">
                        @csrf
                        @method('PUT')
                        @include('layouts.backend.pages.hrd.employee.spl.partials.form-control-edit-spl', ['submit' => 'Update'])
                    </form>
                </div>
            </div>
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
