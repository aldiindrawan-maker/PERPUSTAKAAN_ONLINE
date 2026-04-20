<?php
include_once 'functions.php';
$all_news = getNews();
$main_news = !empty($all_news) ? $all_news[0] : null;
$other_news = array_slice($all_news, 1);
?>

<section class="news-section" id="berita">
    <div class="container">
        <div class="section-header">
            <h2 class="premium-title">Informasi</h2>
            <p>Tetap terhubung dengan aktivitas dan koleksi terbaru di perpustakaan kami.</p>
        </div>

        <div class="news-grid">
            <?php if (empty($all_news)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 50px; color: #a67c52; background: #fff; border-radius: 15px; border: 1px dashed #c19a6b;">
                    <i class="fas fa-newspaper" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.3;"></i>
                    <p>Belum ada berita atau kegiatan terbaru saat ini. Kembali lagi nanti ya!</p>
                </div>
            <?php else: ?>
                <?php foreach ($all_news as $news): ?>
                <div class="news-card">
                    <div class="news-card-img" style="background-image: url('<?= $news['image'] ?>')">
                        <div class="news-category-badge small"><?= $news['category'] ?></div>
                    </div>
                    <div class="news-card-content">
                        <small class="news-date"><?= date('d M Y', strtotime($news['created_at'])) ?></small>
                        <h4><?= $news['title'] ?></h4>
                        <p><?= (strlen($news['excerpt']) > 80) ? substr($news['excerpt'], 0, 80) . '...' : $news['excerpt'] ?></p>
                        <a href="#" class="btn-link">Detail <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
