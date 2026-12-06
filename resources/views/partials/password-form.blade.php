<form class="fm-panel" action="{{ route('account.password') }}" method="post">
    @csrf
    @method('put')
    <h2>Đổi mật khẩu</h2>
    <div class="row g-3">
        <div class="col-md-4">
            <label for="current_password" class="form-label">Mật khẩu hiện tại</label>
            <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password" required>
        </div>
        <div class="col-md-4">
            <label for="new_password" class="form-label">Mật khẩu mới</label>
            <input type="password" id="new_password" name="password" class="form-control" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="col-md-4">
            <label for="password_confirmation" class="form-label">Nhập lại mật khẩu mới</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-outline-success mt-3">Đổi mật khẩu</button>
</form>
