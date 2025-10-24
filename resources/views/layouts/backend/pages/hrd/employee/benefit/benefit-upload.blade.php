@extends('layouts.backend.base')
@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Benefit Upload</h3>
                {{ Breadcrumbs::render() }}
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid starts-->

<div class="container-fluid">
    <div class="row">

        @can('create benefitpayroll')
            @can('view benefitauto')
            <div class="card">
                <div class="card-header font-weight-bold">
                    <h4 class="float-left">Import & Export Employee Benefit (Auto)</h2>
                    <h2 class="float-right">
                        <a href="{{ url('benefit/file-export-auto/xlsx')}}" class="btn btn-primary mr-1">Export Excel Auto</a>
                    </h2>
                </div>
                <div class="card-body">
                    <form id="excel-csv-import-form" method="POST" action="{{ route('benefit.importauto') }}" accept-charset="utf-8" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div>
                                    <label class="form-label">Upload Excel Payroll <sup class="text text-danger">(*)Must Be Correct Format</sup></label>
                                    <div class="input-group">
                                        <input type="file" name="payroll-auto" class="file form-control" data-bs-original-title="" title="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-5">
                                <button type="submit" class="btn btn-primary" id="submit">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endcan

            @can('view benefitmanual')
            <div class="card">
                <div class="card-header font-weight-bold">
                    <h4 class="float-left">Import & Export Employee Benefit (Manual)</h2>
                    <h2 class="float-right">
                        <a href="{{ url('benefit/file-export/xlsx')}}" class="btn btn-danger mr-1">Export Excel Manual</a>
                    </h2>
                </div>
                <div class="card-body">
                    <form id="excel-csv-import-form" method="POST" action="{{ route('benefit.import') }}" accept-charset="utf-8" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div>
                                    <label class="form-label">Upload Excel Payroll <sup class="text text-danger">(*)Must Be Correct Format</sup></label>
                                    <div class="input-group">
                                        <input type="file" name="payroll" class="file form-control" data-bs-original-title="" title="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 mt-5">
                                <button type="submit" class="btn btn-primary" id="submit">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endcan
        @endcan

        @can('create benefithr')
        <div class="card">
            <div class="card-header font-weight-bold">
                <h4 class="float-left">Import Export For Employee Benefit</h2>
                <h2 class="float-right">
                    <a href="{{url('benefit/file-export-hr/xlsx')}}" class="btn btn-success">Export Excel HR</a></h2>
            </div>
            <div class="card-body">
                <form id="excel-csv-import-form" method="POST" action="{{ route('benefit.importhr') }}" accept-charset="utf-8" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Upload Excel Payroll <sup class="text text-danger">(*)Must Be Correct Format</sup></label>
                                <div class="input-group">
                                    <input type="file" name="hr" class="file form-control" data-bs-original-title="" title="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mt-5">
                            <button type="submit" class="btn btn-primary" id="submit">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endcan

    </div>
</div>

<!-- Container-fluid Ends-->
@endsection
