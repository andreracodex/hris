@extends('layouts.backend.base')

@section('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/select2.css') }}">
@endsection

@push('script')
    <script src="{{ asset('/assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ asset('/assets/js/select2/select2-custom.js') }}"></script>
@endpush

@section('isi')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>User Permission Roles</h3>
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
                    <h5>User Assign for "{{ $user->name }}"</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('userrole.edit', $user) }}" method="POST" class="needs-validation" novalidate="">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput1">Email address</label>
                            <input name="email" class="form-control" id="email" value="{{ $user->email }}" type="text" placeholder="name@example.com">
                        </div>
                        <div class="mb-2">
                            <div class="col-md-6">
                                <label class="col-form-label">Pick Roles</label>
                                <select name="roles[]" id="roles" class="js-example-placeholder-multiple" multiple="multiple" aria-placeholder="Select Permissions">
                                    @foreach ($roles as $role)
                                        <option {{ $user->roles()->find($role->id) ? 'selected' : '' }} value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('permission')
                                    <div class="invalid-tooltip">Please Choose Permission.</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                        </div>
                        <button class="btn btn-primary" type="submit">Sync</button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
