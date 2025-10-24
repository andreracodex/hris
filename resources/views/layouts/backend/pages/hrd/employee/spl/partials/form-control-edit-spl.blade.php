<div class="card-header pb-0">
    <h5 class="card-title mb-0">Edit SPL</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-2">
            <div class="mb-3">
                <label class="form-label">Create Date</label>
                <input type="hidden" name="id" value="{{$spl->id}}">
                <input name="spl_create_date" id="spl_create_date" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    value="{{ old('spl_create_date') ?? $create_date }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">Create Date required</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="mb-3">
                <label class="form-label">SPL Start</label>
                <input name="spl_start" id="spl_start" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    value="{{ old('spl_start') ?? \Carbon\Carbon::parse($spl->spl_start)->format('H:i') }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">SPL Start Time required</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="mb-3">
                <label class="input-group clockpicker">SPL End</label>
                <input name="spl_end" id="spl_end" autocomplete="off" class="datepicker-here form-control digits" type="text"
                    value="{{ old('spl_end') ?? \Carbon\Carbon::parse($spl->spl_end)->format('H:i') }}"
                    required>
                <div class="invalid-tooltip" style="top: 0">SPL End Time required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="input-group clockpicker">Jenis Lembur</label>
                <select name="type_lembur" id="type_lembur" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($spl->type_lembur == NULL) selected @endif>Choose Option !</option>
                    <option value="0" @if ($spl->type_lembur == 0) selected @endif>Over Time</option>
                    <option value="1" @if ($spl->type_lembur == 1) selected @endif>Over Day</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">SPL Jenis required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="input-group clockpicker">SPL Option</label>
                <select name="spl_option" id="spl_option" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($spl->spl_option == NULL) selected @endif>Choose SPL Option !</option>
                    @foreach ($spl_option as $item)
                    <option value="{{ $item->id }}" {{ $spl->spl_option == $item->id ? 'selected' : '' }}>{{  $item->keterangan }}</option>
                    @endforeach
                </select>
                <div class="invalid-tooltip" style="top: 0">SPL Option required</div>
            </div>
        </div>
        <div class="col-md-12">
            <div>
                <label class="form-label">SPL Description</label>
                <textarea name="keterangan" id="validationTextarea" class="form-control" rows="5" required
                    placeholder="Enter About your description">{{$spl->keterangan}}</textarea>
                <div class="invalid-tooltip" style="top: 0">Keterangan required</div>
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

