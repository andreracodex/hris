<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="col-sm-12">
    <div class="card">
        <div class="card-header pb-0">
            <h5>Form Employee Edit </h5><b class="text text-primary">({{ $users->name }})</b>
        </div>
        <div class="card-body">
            <div class="f1-steps">
                <div class="f1-progress">
                    <div class="f1-progress-line" data-now-value="16.66" data-number-of-steps="3"></div>
                </div>
                <div class="f1-step active">
                    <div class="f1-step-icon"><i class="fa fa-user"></i></div>
                    <p>Employee</p>
                </div>
                <div class="f1-step">
                    <div class="f1-step-icon"><i class="fa fa-users"></i></div>
                    <p>Employment</p>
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
                                <input class="form-control" name="user_id" value="{{ old('id') ?? $users->id }}" type="text" hidden>
                                <input class="form-control" name="name" value="{{ old('name') ?? $users->name }}" type="text" placeholder="Nama Depan" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Name required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Last Name</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-user"></i></span>
                                <input class="form-control" name="last_name" value="{{ old('last_name') ?? $users->last_name }}" type="text" placeholder="Last Name" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Last Name required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-email"></i></span>
                                <input class="form-control" name="email" value="{{ old('email') ?? $users->email }}" type="email" placeholder="Email" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Email required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">NIK KTP</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-v-card"></i></span>
                                <input class="form-control" onKeyPress="if(this.value.length==16) return false;" min="0" name="nomor_ktp" value="{{ old('nomor_ktp') ?? $users->nomor_ktp }}" type="number" placeholder="NIK. KTP" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">NIK required</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <input class="form-control" name="tempat_lahir" value="{{ old('tempat_lahir') ?? $users->tempat_lahir }}" type="text" placeholder="Tempat Lahir" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Tempat Lahir required</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-calendar"></i></span>
                                <input name="tanggal_lahir" id="tanggal_lahir" autocomplete="off" class="datepicker-here form-control digits" type="text" data-language="id" placeholder="Tanggal Lahir" value="{{ old('tanggal_lahir') ?? $date_emp }}" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Tanggal Lahir required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin_ktp" id="jenis_kelamin_ktp" class="form-control js-example-basic-single"
                                required>
                                <option value="" disabled @if ($users->jenis_kelamin_ktp == NULL) selected @endif>Choose Gender !
                                </option>
                                <option value="1" @if ($users->jenis_kelamin_ktp == 1) selected @endif>Laki - Laki</option>
                                <option value="2" @if ($users->jenis_kelamin_ktp == 2) selected @endif>Perempuan</option>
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
                                <option value="{{ $item->id }}" {{ $users->pendidikan == $item->id ? 'selected' : '' }}>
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
                                <option value="{{ $item->id }}" {{ $users->agama == $item->id ? 'selected' : '' }}>{{ $item->nama }}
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
                                <input class="form-control" name="provinsi_ktp" value="{{ old('provinsi_ktp') ?? $users->provinsi_ktp }}" type="text" placeholder="Provinsi" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Provinsi required</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Kabupaten</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <input class="form-control" name="kabupaten_ktp" value="{{ old('kabupaten_ktp') ?? $users->kabupaten_ktp }}" type="text" placeholder="Kabupaten" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Kabupaten required</div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Kecamatan</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <input class="form-control" name="kecamatan_ktp" value="{{ old('kecamatan_ktp') ?? $users->kecamatan_ktp }}" type="text" placeholder="Kecamatan" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Kecamatan required</div>
                        </div>
                    </div>

                    {{-- <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kelurahan</label>
                            <input class="form-control" name="kelurahan_ktp" type="text"
                                value="{{ old('kelurahan_ktp') ?? $emp->kelurahan_ktp }}" placeholder="Kelurahan" required>
                            <div class="invalid-tooltip" style="top: 0">Kelurahan required</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Desa</label>
                            <input class="form-control" name="desa_ktp" value="{{ old('desa_ktp') ?? $emp->desa_ktp }}" type="text"
                                placeholder="Desa" required>
                            <div class="invalid-tooltip" style="top: 0">Desa required</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Dusun</label>
                            <input class="form-control" name="dusun" value="{{ old('dusun') ?? $emp->dusun }}" type="text"
                                placeholder="Dusun" required>
                            <div class="invalid-tooltip" style="top: 0">Dusun required</div>
                        </div>
                    </div> --}}

                    {{-- <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">RW</label>
                            <input class="form-control" min="0" name="rw_ktp" value="{{ old('rw_ktp') ?? $emp->rw_ktp }}"
                                type="number" placeholder="RW" required>
                            <div class="invalid-tooltip" style="top: 0">RW required</div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">RT</label>
                            <input class="form-control" min="0" name="rt_ktp" value="{{ old('rt_ktp') ?? $emp->rt_ktp }}"
                                type="number" placeholder="RT" required>
                            <div class="invalid-tooltip" style="top: 0">RT required</div>
                        </div>
                    </div> --}}

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">No. Telp</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-call"></i></span>
                                <input class="form-control" name="nomor_telepon_1" value="{{ old('nomor_telepon_1') ?? $users->nomor_telepon_1 }}" type="text" min="0" onKeyPress="if(this.value.length>=13) return false;" placeholder="Telephone" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">No. Telp required</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-cell-phone"></i></span>
                                <input class="form-control" name="nomor_telepon_2" value="{{ old('nomor_telepon_2') ?? $users->nomor_telepon_2 }}" type="text" min="0" onKeyPress="if(this.value.length>=13) return false;" placeholder="Telephone 2" required>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">No. Telp Alternate required</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div>
                            <label class="form-label">Alamat KTP</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <textarea name="alamat_ktp" class="form-control" rows="5" required placeholder="Enter About your address">{{ old('alamat_ktp') ?? $users->alamat_ktp }}</textarea>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Alamat required</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div>
                            <label class="form-label">Alamat Domisili</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                                <textarea name="alamat_domisili" class="form-control" rows="5" required placeholder="Enter About your address">{{ old('alamat_domisili') ?? $users->alamat_domisili }}</textarea>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Domisili required</div>
                        </div>
                    </div>

                    {{-- <div class="col-md-12">
                        <div>
                            <label class="form-label">Keterangan Tambahan</label>
                            <textarea name="keterangan" id="validationTextarea" class="form-control" rows="5" required
                                placeholder="Enter About your description">{{ old('keterangan') ?? $emp->keterangan }}</textarea>
                            <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
                        </div>
                    </div> --}}

                    <div class="f1-buttons mt-5">
                        <button class="btn btn-primary btn-next" type="button">Next</button>
                    </div>
                </div>
            </fieldset>
            <fieldset>
                <div class="row">

                    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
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

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Branch</label>
                            <select name="branch" id="branch" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->branch == NULL) selected @endif >Choose a Branch !</option>
                                @foreach ($branch as $item)
                                <option value="{{ $item->id }}" {{ $emp->branch == $item->id ? 'selected' : '' }}>{{ $item->nama }}
                                </option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Branch Required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">FingerPrint ID</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-finger-print"></i></span>
                                <input class="form-control" name="fingerprint_id" value="{{ old('fingerprint_id') ?? $emp->fingerprint_id }}" type="number" placeholder="No Fingerprint ID" required>
                                <input class="id" id="id" name="id" value="{{ old('id') ?? $emp->id }}" type="number" hidden>
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Finger ID Required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <div class="mb-3">
                            <label class="form-label">NIK ID</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-id-card"></i></span>
                                <input class="form-control" onKeyPress="if(this.value.length==6) return false;" name="nik" value="{{ old('nik') ?? $emp->nik }}" type="number" placeholder="NIK ID">
                            </div>
                            <div class="invalid-tooltip" style="top: 0">NIK required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Departement</label>
                            <select name="fk_department_id" id="fk_department_id"
                                class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->fk_department_id == NULL) selected @endif >Choose a
                                    Department
                                    !</option>
                                @foreach ($depart as $item)
                                <option value="{{ $item->id }}" {{ $emp->fk_department_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_department }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Department required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Divisi</label>
                            <select name="fk_divisi" id="fk_divisi" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->fk_divisi == NULL) selected @endif>Choose a Divisi !
                                </option>

                                @foreach ($divisi as $item)
                                <option value="{{ $item->id }}" {{ $emp->fk_divisi == $item->id ? 'selected' : '' }}>
                                    {{ $item->departement->nama_department }} - {{ $item->nama_divisions }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Divisi required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Section</label>
                            <select name="fk_section" id="fk_section" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->fk_section == NULL) selected @endif>Choose a Section !
                                </option>
                                @foreach ($section as $item)
                                <option value="{{ $item->id }}" {{ $emp->fk_section == $item->id ? 'selected' : '' }}>
                                    {{ $item->divisi->nama_divisions }} - {{ $item->nama_sections }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Section required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Jabatan Pegawai</label>
                            <select name="fk_jabatan" id="fk_jabatan" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->fk_jabatan == NULL) selected @endif>Choose Jabatan !</option>
                                @foreach ($jabatan as $item)
                                <option value="{{ $item->id }}" {{ $emp->fk_jabatan == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Jabatan required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Serikat Pekerja</label>
                            <select name="serikat" id="serikat" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->serikat == NULL) selected @endif>Choose Serikat !</option>
                                @foreach ($serikat as $item)
                                <option value="{{ $item->id }}" {{ $emp->serikat == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_serikat }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Serikat required</div>
                        </div>
                    </div>

                    {{-- <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Work Shift</label>
                            <select name="is_shift" id="is_shift" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->is_shift == NULL) selected @endif>Choose Option !</option>
                                <option value="0" @if ($emp->is_shift == 0) selected @endif>Non Shift</option>
                                <option value="1" @if ($emp->is_shift == 1) selected @endif>Shift</option>
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Work Shift required</div>
                        </div>
                    </div> --}}

                    <div class="col-sm-6 col-md-6" id="hidden">
                        <div class="mb-3">
                            <label class="form-label">Group Schedule Work</label>
                            <select name="fk_jadwal" id="fk_jadwal" class="form-control js-example-basic-single">
                                <option value="" disabled @if ($emp->fk_jadwal == NULL) selected @endif>Choose Group Schedule !</option>
                                @foreach ($jadwal as $item)
                                <option value="{{ $item->id }}" {{ $emp->fk_jadwal == $item->id ? 'selected' : '' }}>{{ $item->nama }} -
                                    {{  \Carbon\Carbon::parse($item->start_kerja)->format("H:i:s") }} - {{ \Carbon\Carbon::parse($item->end_kerja)->format("H:i:s") }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Group required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Status Employee</label>
                            <select name="is_pegawai_tetap" id="is_pegawai_tetap" class="form-control js-example-basic-single"
                                required>
                                <option value="" disabled @if ($emp->is_pegawai_tetap == NULL) selected @endif>Choose Option !
                                </option>
                                <option value="0" @if ($emp->is_pegawai_tetap == 0) selected @endif>Kontrak</option>
                                <option value="1" @if ($emp->is_pegawai_tetap == 1) selected @endif>Pegawai Tetap</option>
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Status Employee required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Status Active Data</label>
                            <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                                <option value="" disabled @if ($emp->is_active == NULL) selected @endif>Choose Option !</option>
                                <option value="0" @if ($emp->is_active == 0) selected @endif>Non Aktif</option>
                                <option value="1" @if ($emp->is_active == 1) selected @endif>Aktif</option>
                            </select>
                            <div class="invalid-tooltip" style="top: 0">Stat required</div>
                        </div>
                    </div>

                    <div class="col-md-12" id="hiddenstatus">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Permanen</label>
                            <input name="date_permanen" id="date_permanen" autocomplete="off" class="datepicker-here form-control digits" type="text"
                                data-language="en" placeholder="Tanggal Permanen" value="{{ old('date_permanen') ?? $date_permanen }}">
                        </div>
                    </div>

                    <div class="col-md-6" id="hiddenstart">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Start Contract</label>
                            <input name="start_contract" id="start_contract" autocomplete="off" class="datepicker-here form-control digits" type="text"
                                data-language="en" placeholder="Tanggal Kontrak Awal" value="{{ old('start_contract') ?? $start_contract }}">
                        </div>
                    </div>

                    <div class="col-md-6" id="hiddenend">
                        <div class="mb-3">
                            <label class="form-label">Tanggal End Contract</label>
                            <input name="end_contract" id="end_contract" autocomplete="off" class="datepicker-here form-control digits" type="text"
                                data-language="en" placeholder="Tanggal Kontrak Akhir" value="{{ old('end_contract') ?? $end_contract }}">
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <div>
                            <label class="form-label">Upload Foto</label>
                            <div class="input-group">
                                <input type="file" name="image" class="image form-control">
                                <input type="text" hidden value="{{ old('image') ?? $users->image_ktp }}" name="image_real">
                                <input type="text" hidden value="{{ old('path') ?? $users->path }}" name="path">
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="mt-3">
                            <label class="form-label">Jam Kerja</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-id-card"></i></span>
                                <input class="form-control" onKeyPress="if(this.value.length==2) return false;" name="jam_kerja" value="{{ old('jam_kerja') ?? $emp->jam_kerja }}" required type="number" placeholder="Jam Kerja">
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Jam Kerja required</div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-md-3">
                        <div class="mt-3">
                            <label class="form-label">Jumlah Cuti Tahunan</label>
                            <div class="input-group"><span class="input-group-text"><i class="icofont icofont-id-card"></i></span>
                                <input class="form-control" onKeyPress="if(this.value.length==2) return false;" name="jumlah_cuti" value="{{ old('jumlah_cuti') ?? $emp->jumlah_cuti }}" required type="number" placeholder="Cuti Tahunan">
                            </div>
                            <div class="invalid-tooltip" style="top: 0">Jumlah Cuti required</div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <div class="container">
                            <div class="row">
                            <a href="#">
                                <img src="{{ asset('/'.$users->path) }}" class='img-fluid w-10' style="border-radius: 50%;" alt="user Photo">
                            </a>
                            </div>
                        </div>
                    </div>

                    <div class="f1-buttons mt-5">
                        <button class="btn btn-danger btn-previous" type="button">Previous</button>
                        <button class="btn btn-primary btn-submit" type="submit">{{ $submit }}</button>
                    </div>
                </div>
            </fieldset>
            {{-- <fieldset>
            <div class="row">
            </div>
            </fieldset> --}}
        </div>
    </div>
</div>
