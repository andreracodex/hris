<div class="card-header pb-0">
    <h5 class="card-title mb-0">Training</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <select name="training_cat_id" id="training_cat_id" class="form-control js-example-basic-single"
                    required>
                    <option value="" disabled>Choose a Division !</option>
                    @foreach ($cat_train as $item)
                    <option value="{{ $item->id}}" @if($item->id == $train->training_cat_id) selected @else @endif
                        >{{ $item->name}}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">Category Training Required</div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Nama Training</label>
                <input class="form-control" name="id" id="id" type="text" value="{{ old('id') ?? $train->id }}" hidden>
                <input class="form-control" name="nama_training"
                    value="{{ old('nama_training') ?? $train->nama_training }}" type="text" placeholder="Training Name"
                    required>
                <div class="invalid-tooltip" style="top: 0">Nama Training required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Training</label>
                <select name="training_option" id="training_option" class="form-control js-example-basic-single"
                    required>
                    <option value="" disabled @if ($train->training_option == NULL) selected @endif>Choose Option !
                    </option>
                    <option value="0" @if ($train->training_option == 0) selected @endif>Internal Training</option>
                    <option value="1" @if ($train->training_option == 1) selected @endif>Exsternal Training</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Status Aktif required</div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Nama Trainer atau Pelatih</label>
                <input class="form-control" name="nama_trainer"
                    value="{{ old('nama_trainer') ?? $train->nama_trainer }}" type="text" placeholder="Trainer Name"
                    required>
                <div class="invalid-tooltip" style="top: 0">Nama Trainer required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="hidden" value="{{$date_start}}" id="tgl_start">
                <input class="form-control datetimepicker-input digits" name="tgl_pelaksanaan" id="tanggalstart" type="text"
                    data-toggle="datetimepicker" data-target="#tanggalstart" placeholder="Tanggal Mulai" value="{{ old('tgl_pelaksanaan') ?? '' }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Selesai required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Tanggal Berakhir</label>
                <input type="hidden" value="{{$date_end}}" id="tgl_end">
                <input name="tgl_selesai" id="tanggalend" class="form-control datetimepicker-input digits" type="text"
                data-toggle="datetimepicker" data-target="#tanggalend" placeholder="Tanggal Selesai" value="{{ old('tgl_selesai') ?? ''}}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Tanggal Selesai required</div>
            </div>
        </div>
        <div class="col-sm-6 col-md-4">
            <div class="mb-3">
                <label class="form-label">Status Aktif</label>
                <select name="is_active" id="is_active" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($train->is_active == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($train->is_active == 0) selected @endif>Non Active</option>
                    <option value="1" @if ($train->is_active == 1) selected @endif>Active</option>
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
