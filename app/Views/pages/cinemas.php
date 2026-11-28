<div class="container">
    <?php page_title( 'OUR CINEMAS', 'Điểm hẹn cho những câu chuyện'); ?>
    <div class="venue-grid"><?php foreach ($cinemas as $cinema) { view_partial('venue', compact('cinema')); } ?></div>
    <div class="notice">
        Thông tin rạp và suất chiếu phục vụ đồ án, không phải dịch vụ tại rạp thật.
    </div>
</div>
