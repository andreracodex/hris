<div class="card-header pb-0">
    <h5 class="card-title mb-0">Accident</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Tanggal Kejadian</label>
                <input name="tanggal" id="tanggal" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="id" placeholder="Tanggal Kejadian" value="{{ old('tanggal') ?? $date_start }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Kejadian required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Waktu Kejadian</label>
                <input class="form-control input-group clockpicker pull-center" name="time" id="time" type="text" value="{{ old('time') ?? $time }}" required>
                <span class="input-group-addon">
                    <span class="glyphicon glyphicon-time"></span>
                </span>
                <div class="invalid-tooltip" style="top: 0">Waktu Kejadian required</div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Nama Korban</label>
                <input class="form-control" name="id" id="id" type="text" value="{{ old('id') ?? $accident->id }}"
                    hidden>
                <input class="form-control" name="korban"
                    value="{{ old('korban') ?? $accident->korban }}" type="text"
                    placeholder="Name Korban" required>
                <div class="invalid-tooltip" style="top: 0">Nama Korban required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Umur Korban</label>
                <input class="form-control" name="umur"
                    value="{{ old('umur') ?? $accident->umur }}" type="number"
                    placeholder="Umur" min="0" required>
                <div class="invalid-tooltip" style="top: 0">Umur required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Jabatan Korban</label>
                <input class="form-control" name="jabatan"
                    value="{{ old('jabatan') ?? $accident->jabatan }}" type="text"
                    placeholder="Jabatan" required>
                <div class="invalid-tooltip" style="top: 0">Jabatan required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" id="department_id" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($accident->department_id == NULL) selected @endif>Choose Department !</option>
                    @foreach ($department as $item)
                    <option value="{{ $item->id }}" {{ $accident->department_id == $item->id ? 'selected' : '' }}>{{ $item->nama_department }}
                    </option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Agama required</div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Nama Saksi atau Yang Terlibat</label>
                <input class="form-control" name="saksi"
                    value="{{ old('saksi') ?? $accident->saksi }}" type="text" placeholder="Name Saksi"
                    required>
                <div class="invalid-tooltip" style="top: 0">Nama Saksi required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Tempat Kejadian Accident</label>
                <input class="form-control" name="lokasi"
                    value="{{ old('lokasi') ?? $accident->lokasi }}" type="text" placeholder="Name TKA"
                    required>
                <div class="invalid-tooltip" style="top: 0">TKA required</div>
            </div>
        </div>
        <div class="col-md-12">
            <div>
                <label class="form-label">Corrective Action</label>
                <textarea name="corrective" id="validationTextarea" class="form-control" rows="5" required
                    placeholder="Enter About your coorective Action">{{ old('corrective') ?? $accident->corrective }}</textarea>
                <div class="invalid-tooltip" style="top: 0">Corrective Action required</div>
            </div>
        </div>
        <div class="col-md-12">
            <div>
                <label class="form-label">Kronologi Kejadian</label>
                <textarea name="kronologi" id="validationTextarea" class="form-control" rows="5" required
                    placeholder="Enter Kronologi description">{{ old('kronologi') ?? $accident->kronologi }}</textarea>
                <div class="invalid-tooltip" style="top: 0">Kronologi required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Body Injured</label>
                <input class="form-control" name="injured"
                    value="{{ old('injured') ?? $accident->injured }}" type="text" placeholder="Injured Body"
                    required>
                <div class="invalid-tooltip" style="top: 0">Injured Body required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Medication Placed</label>
                <input class="form-control" name="placed"
                    value="{{ old('placed') ?? $accident->placed }}" type="text" placeholder="Placed place"
                    required>
                <div class="invalid-tooltip" style="top: 0">Placed Place required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($accident->is_active == NULL) selected @endif>Choose Option !
                    </option>
                    <option value="0" @if ($accident->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($accident->is_active == 1) selected @endif>Active</option>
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
