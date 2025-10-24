
<div class="card-header">
    <h5>Create of SPL</h5>
</div>
<div class="card-body">
    <div class="class row">
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <input name="division_id" value="{{ old('division_id') ?? $dept->fk_divisi }}" type="text" hidden>
                <label class="form-label">Divisi</label>
                <select name="check2" id="check2" class="form-control js-example-basic-single" required>
                    <option value="0">All Divisi !</option>
                    @foreach ($divisi as $item)
                    <option value="{{$item->id}}">{{ $item->nama_divisions }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Tanggal SPL</label>
                <input name="tanggal" id="tanggal" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="id" placeholder="Tanggal SPL" value="{{ old('tanggal') ?? $date_start }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal SPL required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Jenis SPL</label>
                <select name="jenis" id="jenis" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($spl->jenis == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($spl->jenis == 0) selected @endif>Over Time</option>
                    <option value="1" @if ($spl->jenis == 1) selected @endif>Over Day</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Jenis SPL required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">SPL Option</label>
                <select name="spl_option" id="spl_option" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($spl->spl_option == NULL) selected @endif>Choose SPL Option !</option>
                    @foreach ($spl_option as $item)
                    <option value="{{ $item->id }}" {{ $spl->spl_option == $item->id ? 'selected' : '' }}>{{  $item->keterangan }}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Status SPL  Option required</div>
            </div>
        </div>
    </div>
    <div class="table table-hover table-responsive mb-3">
        <table id="table_spl">
            <thead>
                <tr>
                    <th><input name="select_all" value="1" type="checkbox" autocomplete="off">All</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Divisi</th>
                    <th>SPL Start</th>
                    <th>SPL End</th>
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
