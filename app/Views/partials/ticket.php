<article class="ticket">
    <img src="<?= e(poster($movie ?? ['poster' => 0])) ?>" alt="Poster" />
    <div>
        <span class="eyebrow"><?= e($ticket['id']) ?></span>
        <h3><?= e($ticket['movieTitle']) ?></h3>
        <small
            ><?= e($cinemas[$ticket['cinema']]['name'] ?? '') ?> · <?= room_label($ticket['movieId']) ?><br /><?= date_label($ticket['date']) ?> · <?= e($ticket['time']) ?><br />Ghế
            <?= e(implode(', ', $ticket['seats'])) ?> · <?= e($ticket['payment']) ?><br />Combo:
            <?php foreach (
                            $ticket['combos']
                            as $index => $quantity
                        ) {
                            if ($quantity) {
                                echo e($combos[$index]['name']) . ' × ' . (int) $quantity . ' ';
                            }
                        } ?></small
        >
        <p><span class="status <?= $ticket['status'] === 'Đã hủy' ? 'cancel' : '' ?>"><?= e($ticket['status']) ?></span></p>
    </div>
    <div>
        <strong class="link"><?= money($ticket['total']) ?></strong>
        <p><a class="button" href="<?= e(url('ticket', ['id' => $ticket['id']])) ?>">Chi tiết vé</a></p>
        <?php if ( $ticket['status'] === 'Đã thanh toán' && strtotime($ticket['date'] . ' ' . $ticket['time']) > time() ): ?>
        <form method="post" action="index.php">
            <?= action('booking.cancel') ?><input type="hidden" name="id" value="<?= e($ticket['id']) ?>" /><input
                type="hidden"
                name="_return"
                value="history"
            /><button class="danger">Hủy vé</button>
        </form>
        <?php endif; ?>
    </div>
</article>
