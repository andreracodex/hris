@extends('layouts.backend.base')
@section('isi')
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Log Absen</h3>
                    {{ Breadcrumbs::render() }}
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->

    <div class="container-fluid">
        <div class="row">

            @can('create logatt')
                <div class="card">
                    <div class="card-header font-weight-bold">
                        <h4 class="float-left">Import Export Attandance Log</h2>
                            <h2 class="float-right">
                                <a href="{{ url('attendance/file-export/xlsx') }}" class="btn btn-primary mr-1">Export Excel</a>
                                <a href="{{ url('attendance/file-export/csv') }}" class="btn btn-secondary">Export CSV</a>
                            </h2>
                    </div>
                    <div class="card-body">

                        <form id="excel-csv-import-form" method="POST" action="{{ route('file.import') }}"
                            accept-charset="utf-8" enctype="multipart/form-data">

                            @csrf

                            <div class="row">

                                <div class="col-md-6">
                                    <div>
                                        <label class="form-label">Upload Excel <sup class="text text-danger">(*)Partial Only :
                                                Per Month</sup></label>
                                        <div class="input-group">
                                            <input type="file" name="file" class="file form-control"
                                                data-bs-original-title="" title="">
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
