<div class="card-header pb-0">
    <h5 class="card-title mb-0">Create New Shift</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="hidden" name="id" value="{{$jadwal->id}}">
                <input class="form-control" name="nama" value="{{ old('nama') ?? $jadwal->nama }}" required type="text">
                <div class="invalid-tooltip" style="top: 0">Name required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Jam Start</label>
                <input name="start_kerja" id="start_kerja" autocomplete="off" class="datepicker-here form-control digits" type="time"
                    value="{{ old('start_kerja') ?? $jadwal->start_kerja }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Jam Awal required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Jam End</label>
                <input name="end_kerja" id="end_kerja" autocomplete="off" class="datepicker-here form-control digits" type="time"
                value="{{ old('end_kerja') ?? $jadwal->end_kerja }}"
                required>
                <div class="invalid-tooltip" style="top: 0">Jam Akhir required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div>
                <label class="form-label">Keterangan Tambahan</label>
                <textarea name="keterangan" id="validationTextarea" class="form-control" rows="5" required>{{ old('keterangan') ?? $jadwal->keterangan }}</textarea>
                <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-2">
            <div class="mb-3">
                <label class="form-label">Jam Kerja</label>
                <input class="form-control" name="jam_kerja" value="{{ old('jam_kerja') ?? $jadwal->jam_kerja }}" required type="number" min="0">
                <div class="invalid-tooltip" style="top: 0">Jam Kerja required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-2">
            <div class="mb-3">
                <label class="form-label">Total Jam</label>
                <input class="form-control" name="total_jam" value="{{ old('total_jam') ?? $jadwal->total_jam }}" required type="number" min="0">
                <div class="invalid-tooltip" style="top: 0">Total Jam required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($jadwal->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($jadwal->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($jadwal->is_active == 1) selected @endif>Active</option>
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
