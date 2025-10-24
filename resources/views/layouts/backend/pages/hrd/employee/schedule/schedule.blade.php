{{-- @extends('layouts.backend.base')

@section('styles')
<link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/date-picker.css') }}">
@endsection

@push('script')
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.js') }}"></script>
<script src="{{ asset('/assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
@endpush

@section('isi')
<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3> Upload Schedule</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header pb-0">
                    <h5>File Upload Schedule</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('schedule.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label text-left">Month selection</label>
                            <div class="col-xl-5 col-sm-9">
                                <input class="datepicker-here form-control digits" type="text" data-language="en"
                                    data-min-view="months" data-view="months" name="month_year" id="month_year" data-date-format="yyyy-mm"
                                    data-bs-original-title="month_year" title="month_year">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Upload File</label>
                            <div class="col-sm-5">
                                <input class="form-control" type="file" name="excel" id="excel" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </form>


                    <div class="pt-3">
                        This is sample Schedule <a href="{{ asset('assets/documents/jadwal.xlsx')}}"
                            type="file"><strong><i> (Example.xlsx) </i></strong></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}
