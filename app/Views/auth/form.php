<?php $register = $page === 'register';
$forgot = $page === 'forgot';
?>
<div class="auth panel">
    <span class="eyebrow">Welcome to Cineverse</span>
    <h1 style="margin: 12px 0"><?= $register ? 'Tạo tài khoản mới' : ($forgot ? 'Quên mật khẩu?' : 'Chào mừng trở lại') ?></h1>
    <p class="muted">Đặt vé dễ dàng, lưu lại những trải nghiệm đáng nhớ.</p>
    <form method="post" action="index.php">
        <?= action('auth.' . $page) ?><input type="hidden" name="_return" value="<?= e($page) ?>" />
        <?php if ( $register ): ?><label for="name">Họ và tên</label
        ><input
            id="name"
            name="name"
            value="<?= old('name') ?>"
            required
            minlength="2"
            maxlength="70"
            autocomplete="name"
        /><?php endif; ?>
        <label for="email">Email</label
        ><input
            id="email"
            name="email"
            value="<?= old('email') ?>"
            type="email"
            required
            maxlength="100"
            autocomplete="email"
        />
        <?php if ( $register ): ?><label for="phone">Số điện thoại</label
        ><input
            id="phone"
            name="phone"
            value="<?= old('phone') ?>"
            type="tel"
            pattern="0[0-9]{9}"
            required
            autocomplete="tel"
        /><?php endif; ?>
        <?php if ( !$forgot ): ?><label for="password">Mật khẩu</label
        ><input
            id="password"
            name="password"
            type="password"
            minlength="8"
            maxlength="80"
            required
            autocomplete="<?= $register ? 'new-password' : 'current-password' ?>"
        /><?php endif; ?>
        <?php if ( $register ): ?><label for="confirm">Nhập lại mật khẩu</label
        ><input
            id="confirm"
            name="confirm"
            type="password"
            required
            minlength="8"
            maxlength="80"
            autocomplete="new-password"
        /><label
            ><input type="checkbox" name="terms" value="1" required /> Tôi đồng ý với
            <a class="link" href="<?= e(url('help')) ?>">quy định sử dụng</a></label
        ><?php endif; ?>
        <?php if ( $page === 'login' ): ?>
        <p style="text-align: right; margin: 12px 0">
            <a class="link" href="<?= e(url('forgot')) ?>">Quên mật khẩu?</a>
        </p>
        <?php endif; ?>
        <button class="primary" type="submit"><?= $register ? 'Đăng ký tài khoản' : ($forgot ? 'Yêu cầu khôi phục' : 'Đăng nhập') ?></button>
    </form>
    <hr />
    <p style="text-align: center">
        <?php if ( $register ): ?>Đã có tài khoản?
        <a class="link" href="<?= e(url('login')) ?>">Đăng nhập</a><?php else: ?>Chưa có tài
        khoản? <a class="link" href="<?= e(url('register')) ?>">Đăng ký</a><?php endif; ?>
    </p>
    <div class="notice">
        Tài khoản thử: khach@cineverse.vn / Khach@123<br />Admin: admin@cineverse.vn / Admin@123<br />Tài
        khoản mẫu cho XAMPP local.
    </div>
</div>
