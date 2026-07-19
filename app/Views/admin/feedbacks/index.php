<?= view('layout/head') ?>
<?= view('layout/side_nav') ?>

<h2 class="mb-4"><?= $title ?></h2>

<div class="card p-3 shadow-sm">
    <table class="table table-bordered table-hover mt-2">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Pesan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td colspan="5" class="text-center">Data feedback akan muncul di sini.</td>
            </tr>
        </tbody>
    </table>
</div>

<?= view('layout/footer') ?>