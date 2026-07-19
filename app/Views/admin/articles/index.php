<?= view('layout/head') ?>
<?= view('layout/side_nav') ?>

<h2>Daftar Artikel</h2>
<a href="/admin/create_article" class="btn btn-primary mb-3">Tambah Artikel</a>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>ID</th><th>Judul</th><th>Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($articles as $row): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td>
                <span class="badge <?= $row['status'] == 'published' ? 'bg-success' : 'bg-secondary' ?>">
                    <?= $row['status'] ?>
                </span>
            </td>
            <td>
                <a href="/admin/edit_article/<?= $row['id'] ?? 1 ?>" class="btn btn-warning btn-sm">Edit</a>
                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('/admin/delete_article/<?= $row['id'] ?>')">Hapus</button>
            </td>
        
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= view('layout/footer') ?>