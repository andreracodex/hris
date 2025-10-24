<div class="card-header pb-0">
    <h5 class="card-title mb-0">Position</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Nama Jabatan</label>
                <input class="form-control" name="id" id="id" type="text" value="{{ old('id') ?? $jab->id }}" hidden>
                <input class="form-control" name="nama" value="{{ old('nama') ?? $jab->nama }}" type="text" placeholder="Jabatan Name" required>
                <div class="invalid-tooltip" style="top: 0">Nama Jabatan required</div>
            </div>
        </div>
        <div class="col-md-12">
            <div>
                <label class="form-label">Keterangan Jabatan</label>
                <textarea name="keterangan" id="keterangan" class="form-control" rows="5" required
                    placeholder="Keterangan description">{{ old('keterangan') ?? $jab->keterangan }}</textarea>
                <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mt-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($jab->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($jab->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($jab->is_active == 1) selected @endif>Active</option>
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
