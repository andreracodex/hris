
<div class="card-body">
    <div class="class row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Date Budget</label>
                <input name="id" value="{{ old('id') ?? $bud->id }}" type="text" hidden>
                <input name="tanggal" id="tanggal" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="id" placeholder="Tanggal Budget" value="{{ old('tanggal') ?? $date_start }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Budget required</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="mb-3">
                <label class="form-label">Jam Pertama</label>
                <input name="hours_first" id="hours_first" class="form-control" type="number" min="0" value="{{ old('hours_first') ?? $bud->hours_first }}" required>
                <div class="invalid-tooltip" style="top: 0">L1 Jam required</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="mb-3">
                <label class="input-group clockpicker">Jam Kedua</label>
                <input name="hours_two" id="hours_two" class="form-control" type="number" min="0" value="{{ old('hours_two') ?? $bud->hours_two }}" required>
                <div class="invalid-tooltip" style="top: 0">L2 Jam required</div>
            </div>
        </div>
    </div>
</div>
<div class="card-footer text-end">
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="fa fa-save"></i> Simpan
    </button>
    <button type="reset" class="btn btn-danger btn-sm">
        <i class="fa fa-ban"></i> Reset
    </button>
</div>
