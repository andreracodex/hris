
<div class="card-header pb-0">
    <h5 class="card-title mb-0">Periode Slip</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Periode Slip Gaji Awal</label>
                <input name="ide" id="ide" value="{{ old('id') ?? $period->id }}"hidden>
                <input name="period_start" id="period_start" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="id" placeholder="Tanggal Mulai" value="{{ old('period_start') ?? $date_start }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Slip Start required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Periode Slip Gaji Akhir</label>
                <input name="period_end" id="period_end" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="id" placeholder="Tanggal Akhir" value="{{ old('period_end') ?? $date_end }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Slip End required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Send Date</label>
                <input name="send_period" id="send_period" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="id" placeholder="Tanggal Kirim Slip" value="{{ old('send_period') ?? $date_send}}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Send required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($period->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($period->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($period->is_active == 1) selected @endif>Active</option>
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
