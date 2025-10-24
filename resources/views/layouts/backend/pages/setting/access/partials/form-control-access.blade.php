<div class="card-header pb-0">
    <h5 class="card-title mb-0">User Access Control</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nama Karyawan</label>
                <input class="form-control" name="id" id="id" type="text" value="{{ old('id') ?? $emp->id }}" hidden>
                <input class="form-control" name="name"
                    value="{{ old('name') ?? $emp->name }}" type="text" placeholder="Employee Name"
                    readonly disabled>
                <div class="invalid-tooltip" style="top: 0">Nama Karyawan required</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Email </label>
                <input class="form-control" name="email"
                    value="{{ old('email') ?? $emp->email }}" type="email" placeholder="Email"
                    required>
                <div class="invalid-tooltip" style="top: 0">Nama Trainer required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label" for="exampleFormControlInput1">User Type</label>
                <select name="user_type" id="user_type" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($emp->user_type == NULL) selected @endif>Choose Option !</option>
                    <option value="user" @if ($emp->user_type == "user") selected @endif>User</option>
                    <option value="admin" @if ($emp->user_type == "admin") selected @endif>Admin</option>
                </select>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($emp->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($emp->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($emp->is_active == 1) selected @endif>Active</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Status Aktif required</div>
            </div>
        </div>
    </div>
</div>
<div class="card-footer text-end">
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="fa fa-save"></i> {{ $submit }}
    </button>
    <button type="reset" class="btn btn-danger btn-sm">
        <i class="fa fa-ban"></i> Reset
    </button>
</div>

