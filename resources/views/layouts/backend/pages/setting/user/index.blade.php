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
                <h3>User Assign Role</h3>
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
                    <form action="{{ route('userrole.create') }}" method="POST" class="needs-validation" novalidate="">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput1">Email address</label>
                            <input name="email" class="form-control" id="exampleFormControlInput1" type="text" placeholder="name@example.com">
                        </div>
                        <div class="mb-2">
                            <div class="col-md-6">
                                <label class="col-form-label">Pick Roles</label>
                                <select name="roles[]" id="roles" class="js-example-placeholder-multiple" multiple="multiple" aria-placeholder="Select Permissions">
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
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
                    <h5>Assign of Role</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-responsive">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">User Name</th>
                                <th scope="col">User Email</th>
                                <th scope="col">Roles Name</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $user )
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ implode(', ', $user->getRoleNames()->toArray()) }}</td>
                                    <td><a href="{{ route('userrole.edit', $user) }}" class="btn btn-primary btn-sm">Sync</a></td>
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
