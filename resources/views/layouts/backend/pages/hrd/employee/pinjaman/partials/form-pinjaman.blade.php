<div class="card-header pb-0">
    <h5 class="card-title mb-0">Loan Employee</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-12">
            <div class="mb-3">
                <label class="form-label">Employee Name</label>
                <select name="employee_id" id="employee_id" class="form-control js-example-basic-single" required>
                    <option value="" disabled>Choose a Employee !</option>
                        @foreach ($emp as $item)
                            <option value="{{ $item->id }}" @if($item->id == $loan->employee_id) selected @else @endif >{{ $item->name }} ({{ $item->nama_department }})</option>
                        @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Employee Required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-5">
            <div class="mb-3">
                <label class="form-label">Jumlah Nominal</label>
                <input type="hidden" name="pinjaman_id" value="{{$loan->id}}">
                <input class="form-control" name="pinjaman" value="{{ old('pinjaman') ?? $loan->pinjaman }}" min="0" required type="number"
                    placeholder="Jumlah Nominal">
                <div class="invalid-tooltip" style="top: 0">Jumlah Nominal Required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Waktu Pelunasan - (Bulan)</label>
                <input class="form-control" name="bulan" value="{{ old('bulan') ?? $loan->bulan }}" min="0" required type="number"
                    placeholder="Bulan">
                <div class="invalid-tooltip" style="top: 0">Waktu Pelunasan Required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Jenis Pinjaman</label>
                <select name="jenis_pinjaman" id="jenis_pinjaman" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($loan->jenis_pinjaman == NULL) @endif>Choose Option !</option>
                    @foreach ($loan_option as $item)
                    <option value="{{ $item->id }}" {{ $loan->jenis_pinjaman == $item->id ? 'selected' : '' }}>{{  $item->keterangan }}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Jenis Pinjaman required</div>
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
