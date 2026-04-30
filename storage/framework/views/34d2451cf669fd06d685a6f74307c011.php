<?php $__env->startSection('title', 'Daftar Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-title">Daftar Mahasiswa</div>
<div class="page-subtitle">Kelola data mahasiswa — tambah, edit, dan hapus.</div>


<div class="stat-row">
    <div class="stat-card">
        <div class="num"><?php echo e($total); ?></div>
        <div class="lbl">Total Mahasiswa</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Data Mahasiswa</h2>
        <a href="<?php echo e(route('mahasiswas.create')); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>
    <div class="card-body">

        
        <form action="<?php echo e(route('mahasiswas.index')); ?>" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Cari NIM, nama, atau jurusan..." value="<?php echo e(request('search')); ?>">
            <button type="submit">Cari</button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('mahasiswas.index')); ?>">Reset</a>
            <?php endif; ?>
        </form>

        <?php if(request('search')): ?>
            <p style="font-size:0.875rem;color:#888;margin-bottom:12px;">
                Hasil pencarian: <strong>"<?php echo e(request('search')); ?>"</strong> — <?php echo e($mahasiswas->total()); ?> data ditemukan
            </p>
        <?php endif; ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $mahasiswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($mahasiswas->firstItem() + $i); ?></td>
                        <td><span class="badge badge-blue"><?php echo e($m->nim); ?></span></td>
                        <td><strong><?php echo e($m->nama); ?></strong></td>
                        <td><?php echo e($m->jurusan); ?></td>
                        <td><span class="badge badge-green"><?php echo e($m->angkatan); ?></span></td>
                        <td><?php echo e($m->email); ?></td>
                        <td><?php echo e($m->no_hp ?? '-'); ?></td>
                        <td>
                            <div class="actions">
                                
                                <a href="<?php echo e(route('mahasiswas.show', $m->id)); ?>" class="btn btn-secondary btn-sm">Detail</a>

                                
                                <a href="<?php echo e(route('mahasiswas.edit', $m->id)); ?>" class="btn btn-warning btn-sm">Edit</a>

                                
                                <form method="POST" action="<?php echo e(route('mahasiswas.destroy', $m->id)); ?>"
                                      onsubmit="return confirm('Hapus data <?php echo e($m->nama); ?>?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" style="text-align:center;padding:30px;color:#888;">
                            <?php if(request('search')): ?>
                                Tidak ada data yang cocok dengan pencarian "<?php echo e(request('search')); ?>"
                            <?php else: ?>
                                Belum ada data mahasiswa. <a href="<?php echo e(route('mahasiswas.create')); ?>">Tambah sekarang</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <?php if($mahasiswas->hasPages()): ?>
        <div class="pagination">
            
            <?php if($mahasiswas->onFirstPage()): ?>
                <span class="disabled">&laquo;</span>
            <?php else: ?>
                <a href="<?php echo e($mahasiswas->previousPageUrl()); ?>">&laquo;</a>
            <?php endif; ?>

            
            <?php $__currentLoopData = $mahasiswas->links()->elements[0]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($mahasiswas->currentPage() == $page): ?>
                    <span class="active"><?php echo e($page); ?></span>
                <?php else: ?>
                    <a href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($mahasiswas->hasMorePages()): ?>
                <a href="<?php echo e($mahasiswas->nextPageUrl()); ?>">&raquo;</a>
            <?php else: ?>
                <span class="disabled">&raquo;</span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lapto\Documents\SEMESTER 4\workshop laravel\crud\crud_mahasiswa_laravel12\crud_simple\resources\views/mahasiswas/index.blade.php ENDPATH**/ ?>