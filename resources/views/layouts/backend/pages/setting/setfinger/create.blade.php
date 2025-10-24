@extends('layouts.backend.base')

@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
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
    })
</script>
@endpush

@section('isi')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Finger Settings</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>

<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('create setweb')
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h5>Create New User</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('finger.createnew') }}" method="POST" class="needs-validation" novalidate="">
                    @csrf
                    @include('layouts.backend.pages.setting.setfinger.partials.form-create', ['submit' => 'Create'])
                    </form>
                </div>
            </div>
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
