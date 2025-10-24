
<div class="card-header">
    <h5>Payroll Slip</h5>
</div>
<div class="card-body">
    <div class="class row">
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Slip Detail</label>
                <input class="form-control" name="slip_keterangan" value="{{ old('slip_keterangan') ?? $slip->slip_keterangan }}" type="text"
                    placeholder="Slip Detail.." required>
                <div class="invalid-tooltip" style="top: 0">Slip Detail required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-5">
            <div class="mb-3">
                <label class="form-label">Departement</label>
                <select name="fk_department_id" id="fk_department_id" class="form-control js-example-basic-single"
                    required>
                    <option value="0" @if ($slip->department_id == NULL) selected @endif > All
                        !</option>
                    @foreach ($depart as $item)
                    <option value="{{ $item->id }}" {{ $slip->department_id == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_department }}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Department required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Slip Periode</label>
                <select name="slip_period" id="slip_period" class="form-control js-example-basic-single"
                    required>
                    <option value="0" @if ($slip->slip_period == NULL) selected @endif > All
                        !</option>
                    @foreach ($period_slip as $item)
                    <option value="{{ $item->id }}" {{ $slip->slip_period == $item->id ? 'selected' : '' }}>
                        {{ $item->period_name }}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Department required</div>
            </div>
        </div>

    </div>
    <div class="table table-hover table-responsive mb-3">
        <table id="table_slip">
            <thead>
                <tr>
                    <th><input name="select_all" value="1" type="checkbox" autocomplete="off"></th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Department</th>
                    <th>Divisi</th>
                    <th>Shift</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
    <hr>
    <h6>Nb: * Check Checklist (&check;) Sebelum Simpan</h6>
</div>
<div class="card-footer text-end">
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="fa fa-save"></i> Simpan
    </button>
    <button type="reset" class="btn btn-danger btn-sm">
        <i class="fa fa-ban"></i> Reset
    </button>
</div>
