@extends('layouts.backend.base')
@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/bootstrap-clockpicker.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/time-picker/bootstrap-clockpicker.min.js') }}"></script>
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
    $(function () {
        'use strict';
        var input = $('#start_kerja');
        var input2 = $('#end_kerja');

        input.clockpicker({
            autoclose: true
        });

        input2.clockpicker({
            autoclose: true
        });


        // Manual operations
        $('#start_kerja').click(function(e){
            // Have to stop propagation here
            e.stopPropagation();
            input.clockpicker('show')
                    .clockpicker('toggleView', 'hours');
        });
        $('#end_kerja').click(function(e){
            // Have to stop propagation here
            e.stopPropagation();
            input2.clockpicker('show')
                    .clockpicker('toggleView', 'hours');
        });
    });

</script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Shift Schedule</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('edit shift')
        <div class="col-xl-12">
            <form class="card needs-validation" action="{{ route('shift.update', 'jadwal') }}" enctype="multipart/form-data" method="POST" novalidate="">
                @csrf
                @method('PUT')
                @include('layouts.backend.pages.hrd.employee.jadwal.partials.form-control-jadwal',  ['submit' => 'Update'])
            </form>
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
