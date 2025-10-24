<div class="col-xl-8">
    <form class="f1 needs-validation card" enctype="multipart/form-data" action="{{ route('profile.update', 'emp') }}" method="POST" novalidate="">
        <div class="card-header pb-0">
            <h4 class="card-title mb-0">Employee Detail</h4>
            <div class="card-options"><a class="card-options-collapse" href="#"
                    data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                    class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                        class="fe fe-x"></i></a></div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Company</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-office"></i></span>
                            <input class="form-control" value="{{ $data[3]->value }}" disabled type="text" placeholder="Company">
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Branch</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-briefcase-alt-1"></i></span>
                            <input class="form-control" value="{{ $pegawai->brances->nama }}" disabled type="text" placeholder="Branch">
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-6">
                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-user"></i></span>
                            <input class="form-control" name="first_name" value="{{ $pegawai->name }}" type="text" placeholder="First Name" required>
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Name required</div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-user"></i></span>
                            <input class="form-control" name="last_name" value="{{ $pegawai->last_name }}" type="text" placeholder="Last Name" required>
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Last Name required</div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                            <input class="form-control" name="kabupaten_ktp" value="{{ $pegawai->kabupaten_ktp }}"  type="text" placeholder="City">
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Kabupaten / Kota required</div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                            <input class="form-control" name="tempat_lahir" value="{{ $pegawai->tempat_lahir }}"  type="text" placeholder="City">
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Tempat Lahir required</div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                            <input class="datepicker-here form-control digits" id="tanggal_lahir" name="tanggal_lahir" value="{{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('d/m/Y') }}"  type="text" placeholder="City">
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Tanggal Lahir required</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div>
                        <label class="form-label">Alamat KTP</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                            <textarea name="alamat_ktp" class="form-control" rows="5" required>{{ $pegawai->alamat_ktp}}</textarea>
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Alamat required</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div>
                        <label class="form-label">Alamat Domisili</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                            <textarea name="alamat_domisili" class="form-control" rows="5" required>{{ $pegawai->alamat_domisili}}</textarea>
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Alamat required</div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-call"></i></span>
                            <input class="form-control" onKeyPress="if(this.value.length>=12) return false;" id="nomor_telpon_1" name="nomor_telpon_1" type="text" value="{{ $pegawai->nomor_telpon_1 }}" placeholder="Telepon">
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Nomor Telpon required</div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-cell-phone"></i></span>
                            <input class="form-control" onKeyPress="if(this.value.length>=12) return false;" id="nomor_telpon_2" name="nomor_telpon_2" type="text" value="{{ $pegawai->nomor_telpon_2 }}" placeholder="Telepon">
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Nomor HP required</div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div>
                        <label class="form-label">About Me</label>
                        <div class="input-group"><span class="input-group-text"><i class="icofont icofont-pencil-alt-5"></i></span>
                            <textarea class="form-control" name="keterangan" rows="5" placeholder="Enter About your description"></textarea>
                        </div>
                        <div class="invalid-tooltip" style="top: 0">Required</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Update Profile</button>
        </div>
    </form>
</div>
