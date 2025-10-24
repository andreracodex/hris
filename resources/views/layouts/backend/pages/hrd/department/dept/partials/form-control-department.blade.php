<div class="card-header pb-0">
    <h5 class="card-title mb-0">Department</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Nama Department</label>
                <input class="form-control" name="id" id="id" type="text" value="{{ old('id') ?? $depts->id }}" hidden>
                <input class="form-control" name="nama_department" value="{{ old('nama_department') ?? $depts->nama_department }}" type="text" placeholder="Department Name" required>
                <div class="invalid-tooltip" style="top: 0">Nama Department required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Department</label>
                <select name="is_produksi" id="is_produksi" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($depts->is_produksi != NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($depts->is_produksi == 0) selected @endif>Produksi</option>
                    <option value="1" @if ($depts->is_produksi == 1) selected @endif>Non Produksi</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Status Department required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($depts->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($depts->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($depts->is_active == 1) selected @endif>Active</option>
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
