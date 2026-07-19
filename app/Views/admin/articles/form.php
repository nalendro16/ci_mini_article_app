<?= view('layout/head') ?>
<?= view('layout/side_nav') ?>

<h2><?= $title ?></h2>

<?php if(session()->has('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
        <?php foreach(session('errors') as $error): ?>
            <li><?= $error ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="/admin/save_article" method="post">
        <?= csrf_field() ?>
        
        <!-- Input hidden ini kuncinya. Kalau ID ada, CI4 akan melakukan Update. Kalau kosong, CI4 akan melakukan Insert. -->
        <input type="hidden" name="id" value="<?= $article['id'] ?? '' ?>">
        
        <div class="mb-3">
            <label class="form-label">Judul Artikel</label>
            <input type="text" name="title" class="form-control" placeholder="Masukkan judul..." value="<?= old('title', $article['title'] ?? '') ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Isi Artikel</label>
            <textarea name="content" class="form-control" rows="5" placeholder="Tulis konten di sini..."><?= old('content', $article['content'] ?? '') ?></textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="draft" <?= (old('status', $article['status'] ?? '') == 'draft') ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= (old('status', $article['status'] ?? '') == 'published') ? 'selected' : '' ?>>Published</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Artikel</button>
        <a href="/admin/articles" class="btn btn-secondary">Batal</a>
    </form>
    
<?= view('layout/footer') ?>