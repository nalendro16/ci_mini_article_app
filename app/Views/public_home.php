<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pt-5">

<div class="container">
    <div class="row">
        
        <div class="col-md-8 mb-4">
            <h2 class="mb-4">Artikel Terbaru</h2>
            
            <?php if(empty($articles)): ?>
                <div class="alert alert-secondary">Belum ada artikel yang dipublikasikan saat ini.</div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach($articles as $article): ?>
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <h4 class="card-title text-primary mb-2"><?= esc($article['title']) ?></h4>
                                <p class="card-text text-secondary mb-0">
                                    <?= esc(substr($article['content'], 0, 150)) ?>...
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">    
            <div class="card p-4 shadow-sm border-0" style="border-radius: 15px; position: sticky; top: 20px;">
                <h4 class="mb-2 text-center">Menu Aplikasi</h4>
                <p class="text-secondary mb-4 text-center" style="font-size: 0.9rem;">Silakan pilih menu tujuan Anda.</p>
                
                <div class="d-grid gap-3">
                    <a href="/feedback" class="btn btn-primary btn-lg shadow-sm">
                        📝 Kirim Feedback
                    </a>
                    <a href="/admin" class="btn btn-outline-dark btn-lg shadow-sm">
                        ⚙️ Panel Admin
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>