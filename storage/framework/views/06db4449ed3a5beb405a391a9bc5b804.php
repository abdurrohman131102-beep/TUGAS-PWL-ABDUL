<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2>Edit Data Mahasiswa</h2>

        <form action="<?php echo e(route('mahasiswa.update', $mahasiswa->nim)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?> 
            
            <div class="mb-3">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control" value="<?php echo e($mahasiswa->nim); ?>" readonly>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="<?php echo e($mahasiswa->nama); ?>">
            </div>
            <div class="mb-3">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" value="<?php echo e($mahasiswa->kelas); ?>">
            </div>
            <div class="mb-3">
                <label>Mata Kuliah</label>
                <input type="text" name="matakuliah" class="form-control" value="<?php echo e($mahasiswa->matakuliah); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html><?php /**PATH C:\xampp\htdocs\modul1-web-lanjut\resources\views/mahasiswa/edit.blade.php ENDPATH**/ ?>