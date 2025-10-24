<div class="card-header pb-0">
    <h5 class="card-title mb-0">Working Calendar Employee (Off)</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Nama Karyawan</label>
                <input name="id" value="{{ old('id') ?? $working->id }}" type="text" hidden>
                <select name="finger_id" id="finger_id" class="form-control js-example-basic-single"  @if($working->finger_id != null) disabled @endif required>
                    @foreach ($employee as $item)
                    <option value="{{ $item->fingerprint_id }}" {{ $working->finger_id == $item->fingerprint_id ? 'selected' : '' }}>{{  $item->username->name }} - {{ $item->divisi->nama_divisions }}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Status Aktif required</div>
            </div>
        </div>
        @if($working->finger_id != null)
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Head Detail</label>
                <input class="form-control" name="head" value="{{ old('head') ?? $working->head }}" type="text" placeholder="Head" required>
                <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
            </div>
        </div>
        @endif
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input class="form-control" name="keterangan" value="{{ old('keterangan') ?? $working->keterangan }}" type="text" placeholder="Keterangan" required>
                <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Tanggal Off</label>
                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-calendar"></i></span>
                    <input name="kalender_date" id="kalender_date" autocomplete="off" class="datepicker-here form-control digits" type="text" data-language="id" value="{{ old('kalender_date') ?? $date_cal }}" required>
                    <div class="invalid-tooltip" style="top: 10">Tanggal Off required</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Jenis Kalender</label>
                <select name="status" id="status" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($working->status == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($working->status == 0) selected @endif>Minggu Off</option>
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
