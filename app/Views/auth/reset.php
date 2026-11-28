<div class="auth panel">
    <?php page_title( 'Account recovery', 'Đặt lại mật khẩu'); ?>
    <p class="muted">
        XAMPP local: người quản trị máy mở storage/mail.log để lấy token cho email đã yêu cầu. Không
        có email được gửi ra ngoài.
    </p>
    <form method="post" action="index.php">
        <?= action('auth.reset') ?><input type="hidden" name="_return" value="reset" /><label
            >Mã khôi phục<input
                name="token"
                required
                minlength="64"
                maxlength="64"
                autocomplete="off" /></label
        ><label
            >Mật khẩu mới<input
                name="password"
                type="password"
                required
                minlength="8"
                maxlength="80"
                autocomplete="new-password" /></label
        ><label
            >Nhập lại mật khẩu<input
                name="confirm"
                type="password"
                required
                minlength="8"
                maxlength="80"
                autocomplete="new-password" /></label
        ><button class="primary">Đặt lại mật khẩu</button>
    </form>
</div>
