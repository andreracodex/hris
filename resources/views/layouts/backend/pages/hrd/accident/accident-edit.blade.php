@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/timepicker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/time-picker/jquery-clockpicker.min.js') }}"></script>
<script src="{{ asset('/assets/js/time-picker/highlight.min.js') }}"></script>
<script src="{{ asset('/assets/js/time-picker/clockpicker.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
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
    })

</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Accident Edit</h3>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('edit recaccident')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('accident.update', 'acc') }}" method="POST" enctype="multipart/form-data" novalidate="">
                @csrf
                @method('PUT')
                @include('layouts.backend.pages.hrd.accident.partials.form-control-accident',  ['submit' => 'Update'])
            </form>
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
