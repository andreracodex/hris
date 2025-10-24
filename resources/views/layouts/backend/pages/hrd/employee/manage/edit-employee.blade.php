@extends('layouts.backend.base')
@section('styles')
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
<script src="{{ asset('/assets/js/tooltip-init.js') }}"></script>
<script src="{{ asset('/assets/js/form-validation-custom.js') }}"></script>
<script src="{{ asset('/assets/js/form-wizard/form-wizard-three.js') }}"></script>
<script src="{{ asset('/assets/js/form-wizard/jquery.backstretch.min.js') }}"></script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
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

    $(function (){
        $('#hiddenstatus').hide();
        $('#is_pegawai_tetap').on('change', function(){
            var demovalue = $(this).val();
            console.log(demovalue);
            if(demovalue == 0){
                $('#hiddenstatus').hide();
                $('#hiddenstart').show();
                $('#hiddenend').show();
            }else{
                $('#hiddenstatus').show();
                $('#hiddenstart').hide();
                $('#hiddenend').hide();
            }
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
                <h3>Employee Edit</h3>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        @can('edit employee')
        <div class="col-xl-12">
            <form class="f1 needs-validation" enctype="multipart/form-data" action="{{ route('employee.update', 'emp') }}" method="POST" novalidate="">
                @csrf
                @method('PUT')
                @include('layouts.backend.pages.hrd.employee.manage.partials.form-control-emp-edit', ['submit' => 'Update'])
            </form>
        </div>
        @endcan

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
