<div class="card-header pb-0">
    <h5 class="card-title mb-0">Bank</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nama Bank</label>
                <input name="id" value="{{ old('id') ?? $bank->id }}" type="text" hidden>
                <input class="form-control" name="nama_bank" value="{{ old('nama_bank') ?? $bank->nama_bank }}" type="text" placeholder="Bank Name" required>
                <div class="invalid-tooltip" style="top: 0">Nama Bank required</div>
            </div>
        </div>
        <div class="col-md-12">
            <div>
                <label class="form-label">Alamat Bank</label>
                <textarea name="alamat_bank" id="alamat_bank" class="form-control" rows="5" required
                    placeholder="Alamat Bank description">{{ old('alamat_bank') ?? $bank->alamat_bank }}</textarea>
                <div class="invalid-tooltip" style="top: 0">Alamat Keterangan required</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Bank Account</label>
                <input class="form-control" name="bank_account" value="{{ old('bank_account') ?? $bank->bank_account }}" type="text" placeholder="Bank Account" required>
                <div class="invalid-tooltip" style="top: 0">Bank Account required</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nomor Rekening</label>
                <input class="form-control" name="nomor_rekening" value="{{ old('nomor_rekening') ?? $bank->nomor_rekening }}" type="text" placeholder="Nomor Rekening" required>
                <div class="invalid-tooltip" style="top: 0">Nomor Rekening required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($bank->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($bank->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($bank->is_active == 1) selected @endif>Active</option>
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
