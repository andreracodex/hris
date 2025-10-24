@extends('layouts.backend.base')
@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Edit Roles</h3>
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
                    <h5>Edit Role</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('role.update', 'role') }}" enctype="multipart/form-data" method="POST" class="needs-validation" novalidate="">
                        @csrf
                        @method('PUT')
                        @include('layouts.backend.pages.setting.role.partials.form-control-role', ['submit' => 'Update'])
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
