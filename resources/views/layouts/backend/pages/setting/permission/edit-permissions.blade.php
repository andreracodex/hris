@extends('layouts.backend.base')
@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Edit Permission</h3>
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
                    <h5>Edit Permission</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('permission.update', 'permission') }}" enctype="multipart/form-data" method="POST" class="needs-validation" novalidate="">
                        @csrf
                        @method('PUT')
                        @include('layouts.backend.pages.setting.permission.partials.form-control-permission', ['submit' => 'Update'])
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
