<div class="card-header pb-0">
    <h5 class="card-title mb-0">Training Category</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Kode Training</label>
                <input class="form-control" name="training_code" value="{{ old('training_code') ?? $train->training_code }}" type="text" placeholder="Training Kode" required>
                <div class="invalid-tooltip" style="top: 0">Kode Training required</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nama Kategori Training</label>
                <input class="form-control" name="id" id="id" type="number" value="{{ old('id') ?? $train->id }}" hidden>
                <input class="form-control" name="name" value="{{ old('name') ?? $train->name }}" type="text" placeholder="Training Name" required>
                <div class="invalid-tooltip" style="top: 0">Nama Kategori Training required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($train->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($train->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($train->is_active == 1) selected @endif>Active</option>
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
