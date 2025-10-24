<div class="col-xl-8">
    <div class="card-header pb-0">
        <h4 class="card-title mb-0">My Profile</h4>
        <div class="card-options"><a class="card-options-collapse" href="#"
                data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a
                class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                    class="fe fe-x"></i></a></div>
    </div>
    <div class="card-body">
        <div class="row mb-2">
            <div class="profile-title">
                <div class="media"> 
                    <div class="container">
                        <div class="row">
                        <a href="#">
                            @if($pegawai->path==null)
                            <img src="{{ asset('/assets/images/user/default.jpg') }}" class='img-fluid w-10' style="border-radius: 50%;" width="150px;" alt="user Photo">
                            @else
                            <img src="{{ asset('/'.$pegawai->path) }}" class='img-fluid w-10' style="border-radius: 50%;" alt="user Photo">
                            @endif
                        </a>
                        </div>
                    </div>
                    <div class="media-body">
                        <h3 class="mb-1 f-20 txt-primary">{{ Auth()->user()->name }}</h3>
                        <h6 class="f-12 text text-danger">{{ $dept->nama_department }} - NIK : {{ $pegawai->nik }}</h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-email"></i></span>
                        <input class="form-control" name="nik" type="hidden" value="{{ old('nik') ?? $pegawai->nik }}">
                        <input class="form-control" name="email" type="text" placeholder="Email" value="{{ old('email') ?? $pegawai->email }}">
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-unlock"></i></span>
                        <input class="form-control" type="password" name="password" placeholder="Password" value="{{ old('password') ?? Hash::check('INPUT PASSWORD', $pegawai->password) }}">
                    </div>
                    <div class="invalid-tooltip" style="top: 0">Password Required</div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-cell-phone"></i></span>
                        <input class="form-control" name="nomor_telepon_2" value="{{ old('nomor_telepon_2') ?? $pegawai->nomor_telepon_2 }}" type="text" min="0" onKeyPress="if(this.value.length>=13) return false;" placeholder="Telephone 2" required>
                    </div>
                    <div class="invalid-tooltip" style="top: 0">No. Telp Alternate required</div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div>
                    <label class="form-label">Alamat Domisili</label>
                    <div class="input-group"><span class="input-group-text"><i class="icofont icofont-ui-home"></i></span>
                        <textarea name="alamat_domisili" class="form-control" rows="5" required placeholder="Enter About your address">{{ old('alamat_domisili') ?? $pegawai->alamat_domisili }}</textarea>
                    </div>
                    <div class="invalid-tooltip" style="top: 0">Domisili required</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer text-end">
        <button class="btn btn-primary" type="submit">Update</button>
    </div>
</div>
