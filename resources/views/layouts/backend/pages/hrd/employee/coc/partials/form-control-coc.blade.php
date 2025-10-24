<div class="card-header pb-0">
    <h5 class="card-title mb-0">Cost Center</h5>
    <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i
                class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i
                class="fe fe-x"></i></a></div>
</div>
<div class="card-body">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Cost Center</label>
                <input class="form-control" name="id" id="id" type="text" value="{{ old('id') ?? $cost->cost_center_id }}" hidden>
                <input class="form-control" name="cost_center_code" value="{{ old('cost_center_code') ?? $cost->cost_center_code }}" type="text" placeholder="Cost Center Code" required>
                <div class="invalid-tooltip" style="top: 0">Cost Center Code required</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Cost Center Description</label>
                <input class="form-control" name="cost_center_code" value="{{ old('cost_center_code') ?? $cost->cost_center_code }}" type="text" placeholder="Cost Center Description" required>
                <div class="invalid-tooltip" style="top: 0">Cost Center Description required</div>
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
