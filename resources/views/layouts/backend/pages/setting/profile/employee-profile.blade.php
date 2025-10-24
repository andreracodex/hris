@extends('layouts.backend.base')

@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
<script type="text/javascript">
    (function ($) {
        $.fn.inputFilter = function (inputFilter) {
            return this.on("input keydown keyup mousedown mouseup select contextmenu drop", function () {
                if (inputFilter(this.value)) {
                    this.oldValue = this.value;
                    this.oldSelectionStart = this.selectionStart;
                    this.oldSelectionEnd = this.selectionEnd;
                } else if (this.hasOwnProperty("oldValue")) {
                    this.value = this.oldValue;
                    this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
                } else {
                    this.value = "";
                }
            });
        };
    }(jQuery));

    // Install input filters.
    $("#nomor_telpon_1").inputFilter(function (value) {
        return /^-?\d*$/.test(value);
    });
    $("#nomor_telpon_2").inputFilter(function (value) {
        return /^-?\d*$/.test(value);
    });
</script>
@endpush

@section('isi')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Employee Detail</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="edit-profile">
        <div class="row">
            <form class="f1 needs-validation card" enctype="multipart/form-data" action="{{ route('profile.update') }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                @include('layouts.backend.pages.setting.profile.partials.form-control-detail')
                {{-- @include('layouts.backend.pages.setting.profile.partials.form-control-profile') --}}
            </form>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
