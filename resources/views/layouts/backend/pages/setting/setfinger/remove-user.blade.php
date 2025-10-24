@extends('layouts.backend.base')

@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatables.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/datatable-extension.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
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
                <h3>Finger Data</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('delete finger')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Finger Data ( {{ $finger->keterangan }} )</h5>
                    <p>
                        Finger Time: {{ Carbon\Carbon::parse($time)->format('d/M/Y H:i') }}
                    </p>
                    <p>
                        Real time : {{ Carbon\Carbon::now()->format('d/M/Y H:i') }}
                    </p>
                </div>
                <div class="card-body">
                    <h2 class="float-left">
                        <a href="{{ route('finger.createuser', $finger->id)}}" class="btn btn-sm btn-primary">Create</a></h2>
                    <div class="table table-hover table-responsive">
                        <table id="setfinger">
                            <thead>
                                <tr>
                                    <th>UID.</th>
                                    <th>User ID.</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attendace as $key => $atts)
                                <tr>
                                    <th>{{ $atts['uid'] }}</th>
                                    <th>{{ $atts['userid'] }}</th>
                                    <th>{{ $atts['name'] }}</th>
                                    <th>
                                        <a href={{ route('finger.removeuser', [ $atts['uid'], $finger->id ] ) }} name="fingerdata" class="example-popover btn btn-xs btn-danger" type="button" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete Data"><i class="icofont icofont-trash"></i></a>&nbsp;
                                    </th>
                                </tr>
                                @endforeach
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
