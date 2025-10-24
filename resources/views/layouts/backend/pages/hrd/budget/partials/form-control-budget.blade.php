
<div class="card-header">
    <h5>Budget and Cost</h5>
</div>
<div class="card-body">
    <div class="class row">
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Division</label>
                <input name="division_id" value="{{ old('dept') ?? $dept->fk_divisi }}" type="text" hidden>
                <label class="form-label">Divisi</label>
                <select name="check2" id="check2" class="form-control js-example-basic-single" required>
                    <option value="0">All Divisi !</option>
                    @foreach ($divisi as $item)
                    <option value="{{$item->id}}">{{ $item->nama_divisions }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Month Budget</label>
                <input name="tanggal" id="tanggal" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="id" placeholder="Tanggal Budget" value="{{ old('tanggal') ?? $date_start }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Budget required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Budget Option</label>
                <select name="type_budget" id="type_budget" class="form-control js-example-basic-single" required>
                    @foreach ($spl_option as $item)
                    <option value="{{ $item->id }}" {{ $buget->type_budget == $item->id ? 'selected' : '' }}>{{  $item->keterangan }}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Status Budget  Option required</div>
            </div>
        </div>
    </div>
    <div class="table table-hover table-responsive mb-3">
        <table id="table_budget">
            <thead>
                <tr>
                    <th><input name="select_all" value="1" type="checkbox" autocomplete="off"></th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Department</th>
                    <th>Jam Pertama</th>
                    <th>Jam Kedua</th>
                    <th>Keterangan</th>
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
