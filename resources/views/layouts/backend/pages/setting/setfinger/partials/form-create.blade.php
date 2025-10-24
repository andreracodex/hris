<!-- Container-fluid starts-->
<div class="card-body">
    <div class="row">
        <div class="col-sm-6 col-md-3">
            <div class="mb-3">
                <label class="form-label">User ID</label>
                <input class="form-control" name="uid" value="{{ old('uid') ?? $settings->uid }}" min="0" required type="number"
                    placeholder="User ID">
                <div class="invalid-tooltip" style="top: 0">User ID Required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input name="finger" class="form-control" value="{{ old('finger') ?? $finger->id }}" type="text" hidden>
                <input name="name" class="form-control" value="{{ old('name') ?? $settings->name }}" type="text" placeholder="Name" required>
                <div class="invalid-tooltip" style="top: 0">Name Required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" class="form-control" value="{{ old('password') ?? $settings->password }}" type="password" placeholder="Password">
                <div class="invalid-tooltip" style="top: 0">Password</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" id="role" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($settings->role == NULL) selected @endif>Choose Option !</option>
                    <option value="1" @if ($settings->role == 1) selected @endif>Admin</option>
                    <option value="2" @if ($settings->role == 2) selected @endif>User</option>
                </select>
                <div class="invalid-tooltip" style="top: 0">Role User Required</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label class="form-label">Card No</label>
                <input name="cardno" class="form-control" value="{{ old('cardno') ?? $settings->cardno }}" type="number"  min="0"  placeholder="Card No">
                <div class="invalid-tooltip" style="top: 0">Card No Required</div>
            </div>
        </div>
    </div>
</div>
<div class="card-footer text-end">
    <button class="btn btn-primary" type="submit">{{ $submit }}</button>
</div>
<!-- Container-fluid Ends-->
