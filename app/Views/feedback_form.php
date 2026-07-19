<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4" style="max-width: 600px; margin: 0 auto;">
        <h2><?= $title ?></h2>
        <a href="/" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>

    <?php if(session()->has('errors')): ?>
        <div class="alert alert-danger" style="max-width: 600px; margin: 0 auto 1rem auto;">
            <ul class="mb-0">
            <?php foreach(session('errors') as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card p-4 shadow-sm" style="max-width: 600px; margin: 0 auto;">
        <form action="/feedback/save" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Anda</label>
                <input type="text" name="name" class="form-control" value="<?= old('name') ?>" placeholder="Masukkan nama..." required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="nama@email.com" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Pesan</label>
                <textarea name="message" class="form-control" rows="5" placeholder="Tulis pesan Anda di sini..." required><?= old('message') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Kirim Masukan</button>
        </form>
    </div>
</div>

<script>
    
    <?php if(session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('success') ?>',
            timer: 3000,
            showConfirmButton: false
        }).then(() => {
            window.location.href = "/";
        });
    <?php endif; ?>
</script>

</body>
</html>