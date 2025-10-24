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
                <h3>Assign Permission</h3>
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
                    <h5>Assign Permission Role</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('assign.index') }}" method="POST" class="needs-validation" novalidate="">
                        @csrf
                        <div class="mb-2">
                            <div class="col-md-4">
                                <label class="col-form-label">Choose Role</label>
                                <select name="role" id="role" class="js-example-basic-single" required>
                                    <option disabled selected>Choose a Role !</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="invalid-tooltip">Please Choose a Role.</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="col-md-12">
                                <label class="col-form-label">Choose Permission</label>
                                <select name="permission[]" id="permission" class="js-example-placeholder-multiple" multiple="multiple" required aria-placeholder="Select Permissions">
                                    @foreach ($permission as $permi)
                                        <option value="{{ $permi->id }}">{{ $permi->name }}</option>
                                    @endforeach
                                </select>
                                @error('permission')
                                    <div class="invalid-tooltip">Please Choose Permission.</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                        </div>
                        <button class="btn btn-primary" type="submit">Assign</button>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5>Table of Role</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hove table-responsiver">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Role Name</th>
                                <th scope="col">Guard Name</th>
                                <th scope="col">The Permission</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $index => $role )
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>{{ $role->guard_name }}</td>
                                    <td>{{ implode(', ', $role->getPermissionNames()->toArray()) }}</span></td>
                                    <td>{{ $role->created_at->format("d F Y") }}</td>
                                    <td><a href="{{ route('assign.edit', $role) }}" class="btn btn-primary btn-sm">Sync</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Container-fluid Ends-->

@endsection
