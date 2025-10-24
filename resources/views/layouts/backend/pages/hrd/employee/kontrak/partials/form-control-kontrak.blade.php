<div class="card-header pb-0">
    <h5 class="card-title mb-0">Contract - {{ ($contract->username->name) }}</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Contract Start</label>
                <input type="hidden" name="id" value="{{$contract->id}}">
                <input type="hidden" name="old_contract" id="old_contract" value="{{ $old_contract }}">
                <input name="start_contract" id="start_contract" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    placeholder="Kontrak Awal" value="{{ old('start_contract') ?? $date_start }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Awal required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Contract End</label>
                <input name="end_contract" id="end_contract" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    placeholder="Kontrak Akhir" value="{{ old('end_contract') ?? $date_end }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Akhir required</div>
            </div>
        </div>
        <div class="col-sm-3 col-md-2">
            <div class="mb-3">
                <label class="form-label">Finger ID (ID)</label>
                <input type="hidden" name="old_finger" value="{{$contract->fingerprint_id}}">
                <input class="form-control" name="fingerprint_id" value="{{ old('fingerprint_id') ?? $contract->fingerprint_id }}" required min="0" type="number"
                    placeholder="Finger ID">
                <div class="invalid-tooltip" style="top: 0">Finger ID(ID) required</div>
            </div>
        </div>
        <div class="col-sm-3 col-md-2">
            <div class="mb-3">
                <label class="form-label">NIK ID</label>
                <input type="hidden" name="old_nik" value="{{$contract->nik}}">
                <input class="form-control" onKeyPress="if(this.value.length==6) return false;" name="nik" value="{{ old('nik') ?? $contract->nik }}" required min="0" type="number"
                    placeholder="NIK ID">
                <div class="invalid-tooltip" style="top: 0">NIK required</div>
            </div>
        </div>
        <div class="col-md-12">
            <div>
                <label class="form-label">Keterangan Tambahan</label>
                <textarea name="keterangan" id="validationTextarea" class="form-control" rows="5" required
                    placeholder="Enter About your description">{{ old('keterangan') ?? $cnt->keterangan }}</textarea>
                <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="status_kontrak" id="status_kontrak" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($cnt->status_kontrak == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($cnt->status_kontrak == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($cnt->status_kontrak == 1) selected @endif>Active</option>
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
