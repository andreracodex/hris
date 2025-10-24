<div class="card-header pb-0">
    <h5 class="card-title mb-0">Manual Deduction & Benefit</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-5">
            <div class="mb-3">
                <label class="form-label">Nama Karyawan</label>
                <input name="id" id="id" value="{{ old('id') ?? $manual->id }}" hidden>
                <select name="employee_id" id="employee_id" class="form-control js-example-basic-single"
                    required>
                    <option value="0" @if ($manual->employee_id == NULL) selected @endif >Choose Nama Karyawan !</option>
                    @foreach ($emp as $item)
                        <option value="{{ $item->id }}" {{ $manual->employee_id == $item->id ? 'selected' : '' }}>
                            {{ $item->username->name }} - {{ $item->divisi->nama_divisions }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Nama required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Jenis</label>
                <select name="type" id="type" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($manual->type == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($manual->type == 0) selected @endif>Deduction</option>
                    <option value="1" @if ($manual->type == 1) selected @endif>Benefits</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Jenis required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Tanggal Periode</label>
                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-calendar"></i></span>
                    <input name="month_periode" id="month_periode" autocomplete="off" class="datepicker-here form-control digits" type="text" data-language="id" value="{{ old('month_periode') ?? $date_emp }}" required>
                    <div class="invalid-tooltip" style="top: 10">Month Periode required</div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input class="form-control" name="keterangan" value="{{ old('keterangan') ?? $manual->keterangan }}" type="text" placeholder="Keterangan" required>
                <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Value</label>
                <input class="form-control" name="value" value="{{ old('value') ?? $manual->value }}" type="number" min="0" placeholder="Value Amount" required>
                <div class="invalid-tooltip" style="top: 0">Value Amount required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($manual->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($manual->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($manual->is_active == 1) selected @endif>Active</option>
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
