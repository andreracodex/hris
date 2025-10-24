<div class="card-header pb-0">
    <h5 class="card-title mb-0">Section</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Division Name</label>
                <select name="division_id" id="division_id" class="form-control js-example-basic-single" required>
                    <option value="" disabled>Choose a Division !</option>
                        @foreach ($div as $item)
                            <option value="{{ $item->id}}" @if($item->id == $sec->division_id) selected @else @endif >{{ $item->nama_divisions}}</option>
                        @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Division ID Required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Nama Section</label>
                <input name="id" value="{{ old('id') ?? $sec->id }}" type="text" hidden>
                <input class="form-control" name="nama_sections" value="{{ old('nama_sections') ?? $sec->nama_sections }}" type="text" placeholder="Section Name" required>
                <div class="invalid-tooltip" style="top: 0">Nama Sections required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($sec->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($sec->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($sec->is_active == 1) selected @endif>Active</option>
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
