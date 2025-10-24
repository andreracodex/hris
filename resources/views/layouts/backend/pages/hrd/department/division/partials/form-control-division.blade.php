<div class="card-header pb-0">
    <h5 class="card-title mb-0">Division</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Department Name</label>
                <select name="department_id" id="department_id" class="form-control js-example-basic-single" required>
                    <option value="" disabled>Choose a Department !</option>
                        @foreach ($depart as $item)
                            <option value="{{ $item->id}}" @if($item->id == $div->department_id) selected @else @endif >{{ $item->nama_department}}</option>
                        @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Department ID Required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Nama Division</label>
                <input name="id" value="{{ old('id') ?? $div->id }}" type="text" hidden>
                <input class="form-control" name="nama_divisions" value="{{ old('nama_divisions') ?? $div->nama_divisions }}" type="text" placeholder="Division Name" required>
                <div class="invalid-tooltip" style="top: 0">Nama Divisions required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Cost Center</label>
                <input class="form-control" name="cost_center_code" value="{{ old('cost_center_code') ?? $div->cost_center_code }}" type="text" placeholder="Cost Center Code Ex.(QC0001)" min="0" onKeyPress="if(this.value.length>=6) return false;" required>
                <div class="invalid-tooltip" style="top: 0">Cost Center required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Group PM</label>
                <select name="group_pm" id="group_pm" class="form-control js-example-basic-single" required>
                    <option value="" disabled>Choose a Department !</option>
                        @foreach ($group_pm as $item)
                            <option value="{{ $item->id}}" @if($item->id == $div->group_pm) selected @else @endif >{{ $item->name_group}}</option>
                        @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Department ID Required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-2">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($div->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($div->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($div->is_active == 1) selected @endif>Active</option>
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
