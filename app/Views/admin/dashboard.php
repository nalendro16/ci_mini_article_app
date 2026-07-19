<?= view('layout/head') ?>
<?= view('layout/side_nav') ?>

<h2 class="mb-4"><?= $title ?></h2>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-primary text-white p-4 rounded shadow-sm border-0">
            <h5>Total Artikel</h5>
            <h2 class="mb-0"><?= $article_count ?></h2>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-success text-white p-4 rounded shadow-sm border-0">
            <h5>Total Feedback Masuk</h5>
            <h2 class="mb-0"><?= $feedback_count ?></h2>
        </div>
    </div>
</div>

<hr class="my-4">


<h4 class="mb-3">Feedback Terbaru</h4>
<div class="row">
    <?php if(empty($recent_feedbacks)): ?>
        <div class="col-12">
            <div class="alert alert-secondary text-center">Belum ada feedback yang masuk.</div>
        </div>
    <?php else: ?>
        <?php foreach($recent_feedbacks as $fb): ?>
        <div class="col-md-6 mb-3">
            <div class="card h-100 shadow-sm border-0 border-start border-4 border-success">
                <div class="card-body">
                    <h5 class="card-title mb-1"><?= esc($fb['name']) ?></h5>
                    <h6 class="card-subtitle text-muted mb-3" style="font-size: 0.85rem;">
                        <a href="mailto:<?= esc($fb['email']) ?>" class="text-decoration-none"><?= esc($fb['email']) ?></a> &bull; 
                        <?= date('d M Y, H:i', strtotime($fb['created_at'])) ?>
                    </h6>
                    <p class="card-text text-secondary mb-0">"<?= esc($fb['message']) ?>"</p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= view('layout/footer') ?>