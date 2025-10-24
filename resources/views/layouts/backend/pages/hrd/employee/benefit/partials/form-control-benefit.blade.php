<div class="card-header pb-0">
    <h6 class="mb-0">Employee Detail</h6>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">NIK ID</label>
                <input name="id" id="id" value="{{ old('id') ?? $ben->id }}" type="number" hidden>
                <input class="form-control" aria-disabled="disabled" disabled name="nik" value="{{ old('nik') ?? $emp->nik }}" required type="number"
                    placeholder="NIK ID">
                <div class="invalid-tooltip" style="top: 0">NIK required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">First Name</label>
                <input class="form-control" aria-disabled="disabled" disabled name="name" value="{{ old('name') ?? $emp->name }}" type="text"
                    placeholder="Nama Depan" required>
                <div class="invalid-tooltip" style="top: 0">Name required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Last Name</label>
                <input class="form-control" aria-disabled="disabled" disabled name="last_name" value="{{ old('last_name') ?? $emp->last_name }}"
                    type="text" placeholder="Last Name" required>
                <div class="invalid-tooltip" style="top: 0">Last Name required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Department Name</label>
                <select name="department_id" id="department_id" class="form-control js-example-basic-single" disabled required>
                    <option value="" disabled>Choose a Department !</option>
                        @foreach ($depart as $item)
                            <option value="{{ $item->id}}" @if($item->id == $emp->fk_department_id) selected @endif >{{ $item->nama_department}}</option>
                        @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Department ID Required</div>
            </div>
        </div>


        <h6 class="mt-5">Employee Benefits</h6>
        <hr>
        {{-- ninin --}}
        @can('view gaji')
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Gaji Pokok</label>
                <input class="form-control" name="gaji_pokok" value="{{ old('gaji_pokok') ?? $ben->gaji_pokok }}"
                    type="number" min="0" placeholder="Gaji Pokok">
                <div class="invalid-tooltip" style="top: 0">Gaji Pokok required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Gaji Tunjangan</label>
                <input class="form-control" name="gaji_tunjangan" value="{{ old('gaji_tunjangan') ?? $ben->gaji_tunjangan }}"
                    type="number" min="0" placeholder="Gaji Tunjangan">
                <div class="invalid-tooltip" style="top: 0">Gaji Tunjangan required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Metode Pembayaran</label>
                <select name="fk_status_payment" id="fk_status_payment" class="form-control js-example-basic-single">
                    <option value="" disabled @if ($ben->fk_status_payment == NULL) selected @endif>Choose Option !</option>
                    @foreach ($payment as $item)
                        <option value="{{ $item->id}}" @if($item->id == $ben->fk_status_payment) selected @else @endif >{{ $item->payroll_name}}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Metode Pembayaran required</div>
            </div>
        </div>
        @endcan

        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Bank Pembayar</label>
                <select name="fk_bank" id="fk_bank" class="form-control js-example-basic-single"
                    required>
                    <option value="" disabled @if ($ben->fk_bank == NULL) selected @endif>Choose Option !</option>
                    @foreach ($bank as $item)
                        <option value="{{ $item->id}}" @if($item->id == $ben->fk_bank) selected @else @endif >{{ $item->nama_bank}}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Metode Pembayaran required</div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Nomor Rekening</label>
                <input class="form-control" name="nomor_rekening" value="{{ old('nomor_rekening') ?? $ben->nomor_rekening }}"
                    type="number" placeholder="Nomor Rekening" required>
                <div class="invalid-tooltip" style="top: 0">Nomor Rekening required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">NPWP Status</label>
                <select name="npwp_status" id="npwp_status" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->npwp_status == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->npwp_status == 0) selected @endif>Tidak Aktif</option>
                    <option value="1" @if ($ben->npwp_status == 1) selected @endif>Aktif</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Nomor NPWP</label>
                <input class="form-control" id="nomor_npwp" name="nomor_npwp" value="{{ old('nomor_npwp') ?? $ben->nomor_npwp }}"
                    type="text" placeholder="Nomor NPWP" max="15">
                <div class="invalid-tooltip" style="top: 0">Nomor NPWP required</div>
            </div>
        </div>

        <h6 class="mt-5">Status Pernikahan</h6>
        <hr>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Pernikahan</label>
                <select name="status_pernikahan" id="status_pernikahan" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->status_pernikahan == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->status_pernikahan == 0) selected @endif>Belum Menikah</option>
                    <option value="1" @if ($ben->status_pernikahan == 1) selected @endif>Menikah</option>
                    <option value="2" @if ($ben->status_pernikahan == 2) selected @endif>Duda</option>
                    <option value="3" @if ($ben->status_pernikahan == 3) selected @endif>Janda</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>
        <div class="col-md-8" id="jumlah_anak">
            <div class="mb-3">
                <label class="form-label">Jumlah Anak</label>
                <input class="form-control" name="jumlah_anak" value="{{ old('jumlah_anak') ?? $ben->jumlah_anak }}"
                    type="number" placeholder="Jumlah Anak">
                <div class="invalid-tooltip" style="top: 0">Jumlah Anak required</div>
            </div>
        </div>


        <h6 class="mt-5">BPJS Status</h6>
        <hr>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">BPJS Opsi</label>
                <select name="bpjs_opsi" id="bpjs_opsi" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->bpjs_opsi == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->bpjs_opsi == 0) selected @endif>Pribadi (BPU)</option>
                    <option value="1" @if ($ben->bpjs_opsi == 1) selected @endif>Perusahaan</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Option required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Status BPJS</label>
                <select name="bpjs_stat" id="bpjs_stat" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->bpjs_stat == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->bpjs_stat == 0) selected @endif>Not Active</option>
                    <option value="1" @if ($ben->bpjs_stat == 1) selected @endif>Active</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Besaran Potongan BPJS</label>
                <input class="form-control" name="bpjs" value="{{ old('bpjs') ?? $ben->bpjs }}" required
                    type="number" placeholder="Potongan BPJS">
                <div class="invalid-tooltip" style="top: 0">Potongan BPJS required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Tanggal Daftar BPJS</label>
                <input name="bpjs_date" id="bpjs_date" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="en" placeholder="Tanggal Daftar BPJS" value="{{ old('bpjs_date') ??  $ben->bpjs_date }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Daftar required</div>
            </div>
        </div>

        <h6 class="mt-5">BPJTK</h6>
        <hr>
        <div class="col-sm-6 col-md-2">
            <div class="mb-3">
                <label class="form-label">BPJSTK</label>
                <select name="jamsostek_opsi" id="jamsostek_opsi" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->jamsostek_opsi == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->jamsostek_opsi == 0) selected @endif>Pribadi</option>
                    <option value="1" @if ($ben->jamsostek_opsi == 1) selected @endif>Perusahaan</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-2">
            <div class="mb-3">
                <label class="form-label">Status Askes</label>
                <select name="jamsostek_stat" id="jamsostek_stat" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->jamsostek_stat == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->jamsostek_stat == 0) selected @endif>Not Active</option>
                    <option value="1" @if ($ben->jamsostek_stat == 1) selected @endif>Active</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="mb-3">
                <label class="form-label">Besaran Potongan Askes</label>
                <input class="form-control" name="jamsostek" value="{{ old('jamsostek') ?? $ben->jamsostek }}"
                    type="number" placeholder="Potongan Askes" required>
                <div class="invalid-tooltip" style="top: 0">Besaran Potongan required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Tanggal Daftar Askes</label>
                <input name="jamsostek_date" id="jamsostek_date" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    data-language="en" placeholder="Tanggal Daftar Askes" value="{{ old('jamsostek_date') ??  $ben->jamsostek_date }}"
                    >
                <div class="invalid-tooltip" style="top: 0">Tanggal Askes required</div>
            </div>
        </div>

        <h6 class="mt-5">PPh</h6>
        <hr>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">PPh Status</label>
                <select name="pph_status" id="pph_status" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->pph_status == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->pph_status == 0) selected @endif>Include PPh</option>
                    <option value="1" @if ($ben->pph_status == 1) selected @endif>Exclude PPh</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Besaran Potongan PPh</label>
                <input class="form-control" name="pph" value="{{ old('pph') ?? $ben->pph }}"
                    type="number" placeholder="Potongan PPh" required>
                <div class="invalid-tooltip" style="top: 0">Besaran Potongan required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Kelompok Costing</label>
                <select name="fk_kelompok_costing" id="fk_kelompok_costing" class="form-control js-example-basic-single"
                    required>
                    <option value="" disabled @if ($ben->fk_kelompok_costing == NULL) selected @endif>Choose Option !</option>
                    @foreach ($kelompok as $item)
                        <option value="{{ $item->id}}" @if($item->id == $ben->fk_kelompok_costing) selected @else @endif >{{ $item->name_group}}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Metode Pembayaran required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Status Active Data</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" disabled required>
                    <option value="" disabled @if ($ben->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->is_active == 0) selected @endif>Non Aktif</option>
                    <option value="1" @if ($ben->is_active == 1) selected @endif>Aktif</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>

        <h6 class="mt-5">Deduction</h6>
        <hr>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Besaran Tabungan Koperasi (Potongan)</label>
                <input class="form-control" name="tabungan_koperasi" value="{{ old('tabungan_koperasi') ?? $ben->tabungan_koperasi }}"
                    type="number" placeholder="Potongan Koperasi" required>
                <div class="invalid-tooltip" style="top: 0">Besaran Potongan Koperasi required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-2">
            <div class="mb-3">
                <label class="form-label">Status Tabungan</label>
                <select name="tabungan_kop_state" id="tabungan_kop_state" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($ben->tabungan_kop_state == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($ben->tabungan_kop_state == 0) selected @endif>Not Active</option>
                    <option value="1" @if ($ben->tabungan_kop_state == 1) selected @endif>Active</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Stat required</div>
            </div>
        </div>

        <h6 class="mt-5">Extra Benefits</h6>
        <hr>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">Uang Transport</label>
                <input class="form-control" name="uang_transport" value="{{ old('uang_transport') ?? $ben->uang_transport }}"
                    type="number" placeholder="Uang Transport" required>
                <div class="invalid-tooltip" style="top: 0">Uang Transport required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <div class="mb-3">
                    <label class="form-label">Uang Makan</label>
                    <input class="form-control" name="uang_makan" value="{{ old('uang_makan') ?? $ben->uang_makan }}"
                        type="number" placeholder="Uang Makan" required>
                    <div class="invalid-tooltip" style="top: 0">Uang Makan required</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <div class="mb-3">
                    <label class="form-label">Uang Asuransi</label>
                    <input class="form-control" name="uang_asuransi" value="{{ old('uang_asuransi') ?? $ben->uang_asuransi }}"
                        type="number" placeholder="Uang Asuransi" required>
                    <div class="invalid-tooltip" style="top: 0">Uang Asuransi required</div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card-footer text-end">
    @if($edit==1)
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="fa fa-save"></i> {{ $submit }}
    </button>
    <button type="reset" class="btn btn-danger btn-sm">
        <i class="fa fa-ban"></i> Reset
    </button>
    @endif
</div>
