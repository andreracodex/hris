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
                <h3>Sync Permission</h3>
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
                    <form action="{{ route('assign.edit', $role) }}" method="POST" class="needs-validation" novalidate="">
                        @method('PUT')
                        @csrf
                        <div class="mb-2">
                            <div class="col-md-4">
                                <label class="col-form-label">Choose Role</label>
                                <select name="role" id="role" class="js-example-basic-single" required>
                                    <option disabled>Choose a Role !</option>
                                    @foreach ($roles as $item)
                                        <option {{ $role->id  == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->name }}</option>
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
                                        <option {{ $role->permissions()->find($permi->id) ? 'selected' : '' }} value="{{ $permi->id }}">{{ $permi->name }}</option>
                                    @endforeach
                                </select>
                                @error('permision')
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
