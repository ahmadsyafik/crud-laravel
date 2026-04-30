<?php $__env->startSection('title', 'Detail Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-title">Detail Mahasiswa</div>
<div class="page-subtitle">Informasi lengkap data mahasiswa.</div>

<div class="card">
    <div class="card-header">
        <h2><?php echo e($mahasiswa->nama); ?></h2>
        <div style="display:flex;gap:8px;">
            <a href="<?php echo e(route('mahasiswas.edit', $mahasiswa->id)); ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
            <a href="<?php echo e(route('mahasiswas.index')); ?>" class="btn btn-secondary btn-sm">← Kembali</a>
        </div>
    </div>
    <div class="card-body">

        <table class="detail-table">
            <tr>
                <td>NIM</td>
                <td><span class="badge badge-blue"><?php echo e($mahasiswa->nim); ?></span></td>
            </tr>
            <tr>
                <td>Nama Lengkap</td>
                <td><strong><?php echo e($mahasiswa->nama); ?></strong></td>
            </tr>
            <tr>
                <td>Jurusan / Prodi</td>
                <td><?php echo e($mahasiswa->jurusan); ?></td>
            </tr>
            <tr>
                <td>Angkatan</td>
                <td><span class="badge badge-green"><?php echo e($mahasiswa->angkatan); ?></span></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><a href="mailto:<?php echo e($mahasiswa->email); ?>" style="color:#3498db;"><?php echo e($mahasiswa->email); ?></a></td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td><?php echo e($mahasiswa->no_hp ?? '<em style="color:#aaa;">Tidak diisi</em>'); ?></td>
            </tr>
            <tr>
                <td>Terdaftar</td>
                <td><?php echo e($mahasiswa->created_at->format('d M Y, H:i')); ?> WIB</td>
            </tr>
            <tr>
                <td>Terakhir Diubah</td>
                <td><?php echo e($mahasiswa->updated_at->format('d M Y, H:i')); ?> WIB</td>
            </tr>
        </table>

        <div style="margin-top:20px;padding-top:16px;border-top:1px solid #eee;display:flex;gap:10px;">
            <a href="<?php echo e(route('mahasiswas.edit', $mahasiswa->id)); ?>" class="btn btn-warning">✏️ Edit Data</a>

            
            <form method="POST" action="<?php echo e(route('mahasiswas.destroy', $mahasiswa->id)); ?>"
                  onsubmit="return confirm('Yakin ingin menghapus data <?php echo e($mahasiswa->nama); ?>? Tindakan ini tidak bisa dibatalkan.')">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn btn-danger">🗑️ Hapus Data</button>
            </form>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lapto\Documents\SEMESTER 4\workshop laravel\crud\crud_mahasiswa_laravel12\crud_simple\resources\views/mahasiswas/show.blade.php ENDPATH**/ ?>