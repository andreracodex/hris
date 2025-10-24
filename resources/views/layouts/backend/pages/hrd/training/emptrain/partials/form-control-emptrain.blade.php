<div class="card-header pb-0">
    <h6 class="mb-0">Employee Training</h6>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-12">
            <div class="mb-3">
                <label class="form-label">List Nama Training</label>
                <select name="fk_training" id="fk_training" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($list->train == NULL) selected @endif >Choose a Train !</option>
                    @foreach ($list_training as $item)
                    <option value="{{ $item->id }}" {{ $list->train == $item->id ? 'selected' : '' }}>{{ $item->nama_training }}
                    </option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">List Nama Training Required</div>
            </div>
            <hr>
            <div class="form-group">
                <ul id="list_nama" class="list-group list-group-flush">
                </ul>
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
