<!-- Container-fluid starts-->
<div class="card-body">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">IP</label>
                <input name="id" class="form-control" value="{{ old('id') ?? $settings->id }}" type="text" hidden>
                <input name="ip" class="form-control" value="{{ old('ip') ?? $settings->ip }}" type="text" placeholder="IP Finger" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Port</label>
                <input name="port" class="form-control" value="{{ old('port') ?? $settings->port }}" min="0" type="number" placeholder="Port" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Terminal</label>
                <select name="terminal_id" id="terminal_id" class="form-control js-example-basic-single" required>
                    <option value="" disabled @if ($settings->TerminalID == NULL) selected @endif>Choose Option !</option>
                    <option value="1" @if ($settings->TerminalID == 1) selected @endif>Masuk</option>
                    <option value="2" @if ($settings->TerminalID == 2) selected @endif>Pulang</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">User Finger</label>
                <input name="user_finger" class="form-control" value="{{ old('user_finger') ?? $settings->user_finger }}" type="text" placeholder="Value">
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" class="form-control" value="{{ old('password') ?? $settings->password }}" type="text" placeholder="Value">
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input name="keterangan" class="form-control" value="{{ old('keterangan') ?? $settings->keterangan }}" type="text" placeholder="Value" required>
            </div>
        </div>
    </div>
</div>
<div class="card-footer text-end">
    <button class="btn btn-primary" type="submit">{{ $submit }}</button>
</div>
<!-- Container-fluid Ends-->
