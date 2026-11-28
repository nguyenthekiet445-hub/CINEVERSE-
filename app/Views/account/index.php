<div class="container profile">
    <?php page_title( 'Your Cineverse', 'Tài khoản cá nhân', 'Quản lý thông tin và bảo vệ tài khoản của bạn.'); ?>
    <div class="panel">
        <h3>Thông tin cá nhân</h3>
        <form method="post" action="index.php">
            <?= action('auth.profile') ?><input type="hidden" name="_return" value="account" />
            <div class="form-grid">
                <label
                    >Họ tên<input
                        name="name"
                        value="<?= old('name', $currentUser['name']) ?>"
                        required
                        minlength="2"
                        maxlength="70" /></label
                ><label
                    >Email<input
                        name="email"
                        type="email"
                        value="<?= old('email', $currentUser['email']) ?>"
                        required
                        maxlength="100" /></label
                ><label
                    >Số điện thoại<input
                        name="phone"
                        value="<?= old('phone', $currentUser['phone']) ?>"
                        required
                        pattern="0[0-9]{9}" /></label
                ><label>Hạng thành viên<input value="Cineverse Member" disabled /></label>
            </div>
            <button class="primary" style="margin-top: 15px">Lưu thay đổi</button>
        </form>
    </div>
    <div class="panel" style="margin-top: 22px">
        <h3>Đổi mật khẩu</h3>
        <form method="post" action="index.php">
            <?= action('auth.password') ?><input type="hidden" name="_return" value="account" /><label
                >Mật khẩu hiện tại<input
                    name="old"
                    type="password"
                    required
                    autocomplete="current-password"
            /></label>
            <div class="form-grid">
                <label
                    >Mật khẩu mới<input
                        name="password"
                        type="password"
                        minlength="8"
                        maxlength="80"
                        required
                        autocomplete="new-password" /></label
                ><label
                    >Nhập lại mật khẩu<input
                        name="confirm"
                        type="password"
                        minlength="8"
                        maxlength="80"
                        required
                        autocomplete="new-password"
                /></label>
            </div>
            <button>Đổi mật khẩu</button>
        </form>
    </div>
    <div class="inline" style="margin-top: 24px">
        <a class="button" href="<?= e(url('history')) ?>">Xem vé của tôi</a>
        <form method="post" action="index.php">
            <?= action('auth.logout') ?><button class="danger">Đăng xuất</button>
        </form>
    </div>
</div>
