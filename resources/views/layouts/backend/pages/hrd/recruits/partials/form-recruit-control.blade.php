<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="col-sm-12">
    <div class="card">
        <div class="card-header pb-0">
            <h5>Form Requirements Registration</h5>
        </div>
        <div class="card-body">
            <div class="f1-steps">
                <div class="f1-progress">
                    <div class="f1-progress-line" data-now-value="16.66" data-number-of-steps="3"></div>
                </div>
                <div class="f1-step active">
                    <div class="f1-step-icon"><i class="fa fa-user"></i></div>
                    <p>Requirement</p>
                </div>
                <div class="f1-step">
                    <div class="f1-step-icon"><i class="fa fa-users"></i></div>
                    <p>Candidate History</p>
                </div>
                {{-- <div class="f1-step">
                    <div class="f1-step-icon"><i class="fa fa-edit"></i></div>
                    <p>Identification</p>
                </div> --}}
            </div>
            <fieldset style="display: block;">
                <div class="row">

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">First Name</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-user"></i></span>
                                <input class="form-control" name="name" value="{{ old('name') ?? $users->name }}" type="text" required>
                                <div class="invalid-tooltip" style="top: 10">Name required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Last Name</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-user"></i></span>
                                <input class="form-control" name="last_name" value="{{ old('last_name') ?? $users->last_name }}" type="text" required>
                                <div class="invalid-tooltip" style="top: 10">Last Name required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-email"></i></span>
                                <input class="form-control" name="email" value="{{ old('email') ?? $users->email }}" type="email" required>
                                <div class="invalid-tooltip" style="top: 10">Email required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">NIK KTP</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-v-card"></i></span>
                                <input class="form-control" onKeyPress="if(this.value.length==16) return false;" min="0" name="nomor_ktp" value="{{ old('nomor_ktp') ?? $users->nomor_ktp }}" type="number" required>
                                <div class="invalid-tooltip" style="top: 10">NIK required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <input class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir') ?? $users->tempat_lahir }}" type="text" required>
                                <div class="invalid-tooltip" style="top: 10">Tempat Lahir required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-calendar"></i></span>
                                <input name="tanggal_lahir" id="tanggal_lahir" autocomplete="off" class="datepicker-here form-control digits" type="text" data-language="id" value="{{ old('tanggal_lahir') ?? $users->date }}" required>
                                <div class="invalid-tooltip" style="top: 10">Tanggal Lahir required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin_ktp" id="jenis_kelamin_ktp" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($users->jenis_kelamin_ktp == NULL) selected @endif>Choose Gender !</option>
                                <option value="{{ old(1) ?? 1 }}" @if ($users->jenis_kelamin_ktp == 1) selected @endif>Laki - Laki</option>
                                <option value="{{ old(2) ?? 2 }}" @if ($users->jenis_kelamin_ktp == 2) selected @endif>Perempuan</option>
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Jenis Kelamin required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Pendidikan</label>
                            <select name="pendidikan" id="pendidikan" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($users->pendidikan == NULL) selected @endif>Choose Pendidikan !
                                </option>
                                @foreach ($pendidikan as $item)
                                <option value="{{ old($item->id) ?? $item->id }}" {{ $users->pendidikan == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Pendidikan required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Agama</label>
                            <select name="agama" id="agama" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($users->agama == NULL) selected @endif>Choose Agama !</option>
                                @foreach ($agama as $item)
                                <option value="{{ old($item->id) ?? $item->id }}" {{ $users->agama == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                                </option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Agama required</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Provinsi</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <input class="form-control" name="provinsi_ktp" value="{{ old('provinsi_ktp') ?? $users->provinsi_ktp }}" type="text" required>
                                <div class="invalid-tooltip" style="top: 10">Provinsi required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Kabupaten</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <input class="form-control" name="kabupaten_ktp" value="{{ old('kabupaten_ktp') ?? $users->kabupaten_ktp }}" type="text" required>
                                <div class="invalid-tooltip" style="top: 10">Kabupaten required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Kecamatan</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <input class="form-control" name="kecamatan_ktp" value="{{ old('kecamatan_ktp') ?? $users->kecamatan_ktp }}" type="text" required>
                                <div class="invalid-tooltip" style="top: 10">Kecamatan required</div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kelurahan</label>
                            <input class="form-control" name="kelurahan_ktp" type="text"
                                value="{{ old('kelurahan_ktp') ?? $users->kelurahan_ktp }}" placeholder="Kelurahan" required>
                            <div class="invalid-tooltip" style="top: 0">Kelurahan required</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Desa</label>
                            <input class="form-control" name="desa_ktp" value="{{ old('desa_ktp') ?? $users->desa_ktp }}" type="text"
                                placeholder="Desa" required>
                            <div class="invalid-tooltip" style="top: 0">Desa required</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Dusun</label>
                            <input class="form-control" name="dusun" value="{{ old('dusun') ?? $users->dusun }}" type="text"
                                placeholder="Dusun" required>
                            <div class="invalid-tooltip" style="top: 0">Dusun required</div>
                        </div>
                    </div> --}}

                    {{-- <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">RW</label>
                            <input class="form-control" min="0" name="rw_ktp" value="{{ old('rw_ktp') ?? $users->rw_ktp }}"
                                type="number" placeholder="RW" required>
                            <div class="invalid-tooltip" style="top: 0">RW required</div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">RT</label>
                            <input class="form-control" min="0" name="rt_ktp" value="{{ old('rt_ktp') ?? $users->rt_ktp }}"
                                type="number" placeholder="RT" required>
                            <div class="invalid-tooltip" style="top: 0">RT required</div>
                        </div>
                    </div> --}}

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">No. Telp</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-call"></i></span>
                                <input class="form-control" name="nomor_telepon_1" value="{{ old('nomor_telepon_1') ?? $users->nomor_telepon_1 }}" type="number" min="0" onKeyPress="if(this.value.length>=12) return false;" required>
                                <div class="invalid-tooltip" style="top: 10">No. Telp required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-cell-phone"></i></span>
                                <input class="form-control" name="nomor_telepon_2" value="{{ old('nomor_telepon_2') ?? $users->nomor_telepon_2 }}" type="number" min="0" onKeyPress="if(this.value.length>=12) return false;" required>
                                <div class="invalid-tooltip" style="top: 10">No. Telp Alternate required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div>
                            <label class="form-label">Alamat KTP</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <textarea name="alamat_ktp" class="form-control" rows="5" required>{{ old('alamat_ktp') ?? $users->alamat_ktp }}</textarea>
                                <div class="invalid-tooltip" style="top: 10">Alamat required</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div>
                            <label class="form-label">Keterangan Tambahan</label>
                            <textarea name="keterangan" id="validationTextarea" class="form-control" rows="5" required
                                placeholder="Enter About your description">{{ old('keterangan') ?? $users->keterangan }}</textarea>
                            <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
                        </div>
                    </div>

                    <div class="f1-buttons mt-5">
                        <button class="btn btn-primary btn-next" type="button">Next</button>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <div class="row">
                    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalLabel">Crop Image</h5>
                                    <button type="button" id="close" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="img-container">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <img id="image" src="#">
                                            </div>
                                            <div class="col-md-4">
                                                <div class="preview"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="exit">Done</button>
                                    <button type="button" class="btn btn-primary" id="crop">Crop</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Work Shift</label>
                            <select name="is_shift" id="is_shift" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($users->is_shift == NULL) selected @endif>Choose Option !</option>
                                <option value="0" @if ($users->is_shift == 0) selected @endif>Non Shift</option>
                                <option value="1" @if ($users->is_shift == 1) selected @endif>Shift</option>
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Work Shift required</div>
                        </div>
                    </div> --}}

                    <div class="row section">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Company Name</label>
                                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                    <input class="form-control" id="company_name" name="company_name" value="{{ old('company_name') ?? $users_detail->company_name }}" type="text" required>
                                    <div class="invalid-tooltip" style="top: 10">Kecamatan required</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-calendar"></i></span>
                                    <input name="working_period_start" id="working_period_start" autocomplete="off" class="datepicker-here form-control digits" type="text" data-language="id" value="{{ old('working_period_start') ?? $users_detail->working_period_start }}" required>
                                    <div class="invalid-tooltip" style="top: 10">Tanggal Mulai required</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Akhir</label>
                                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-calendar"></i></span>
                                    <input name="working_period_end" id="working_period_end" autocomplete="off" class="datepicker-here form-control digits" type="text" data-language="id" value="{{ old('working_period_end') ?? $users_detail->working_period_end }}" required>
                                    <div class="invalid-tooltip" style="top: 10">Tanggal Akhir required</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row section2">
                        <div class="col-md-4">
                            <div>
                                <label class="form-label">Duties</label>
                                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-office"></i></span>
                                    <textarea name="duties" id="duties" class="form-control" rows="5" required>{{ old('duties') ?? $users_detail->duties }}</textarea>
                                    <div class="invalid-tooltip" style="top: 10">Domisili required</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div>
                                <label class="form-label">Duties Explanation</label>
                                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-office"></i></span>
                                    <textarea name="duties_explanation" id="duties_explanation" class="form-control" rows="5" required>{{ old('duties_explanation') ?? $users_detail->duties_explanation }}</textarea>
                                    <div class="invalid-tooltip" style="top: 10">Domisili required</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Leader or Supervissor</label>
                                <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-office"></i></span>
                                    <input class="form-control" name="suppervisor" id="suppervisor" value="{{ old('suppervisor') ?? $users_detail->suppervisor }}" type="text" required>
                                    <div class="invalid-tooltip" style="top: 10">Leader required</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2 mt-2">
                                <button class="btn btn-primary add_row">Add</button>
                            </div>
                        </div>


                    </div>

                    <div class="row"></div>
                        <div class="col-sm-6 col-md-4 mt-3">
                            <div class="mb-3">
                                <label class="form-label">Status Active Data</label>
                                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                                    <option value="" disabled @if ($users->is_active == NULL) selected @endif>Choose Option !</option>
                                    <option value="{{ old(0) ?? 0 }}" @if ($users->is_active == 0) selected @endif>Non Aktif</option>
                                    <option value="{{ old(1) ?? 1 }}" @if ($users->is_active == 1) selected @endif>Aktif</option>
                                </select>
                                <div class="invalid-tooltip" style="top: 0">Stat required</div>
                            </div>
                        </div>

                        <div class="col-md-4 mt-3">
                            <div>
                                <label class="form-label">Upload Foto <sup class="text text-danger">(*)Max Only : 2MB</sup></label>
                                <div class="input-group">
                                    <input type="file" name="image" class="image form-control">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="f1-buttons mt-5">
                        <button class="btn btn-danger btn-previous" type="button">Previous</button>
                        <button class="btn btn-primary btn-submit" type="submit">{{ $submit }}</button>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>
</div>
