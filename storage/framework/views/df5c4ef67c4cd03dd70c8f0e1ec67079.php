<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'CRUD Mahasiswa'); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; }

        /* NAVBAR */
        .navbar { background: #2c3e50; color: #fff; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; }
        .navbar-brand { font-size: 1.2rem; font-weight: bold; color: #fff; text-decoration: none; }
        .navbar-nav { display: flex; gap: 16px; }
        .navbar-nav a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 0.9rem; }
        .navbar-nav a:hover { color: #fff; }

        /* CONTAINER */
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        /* CARD */
        .card { background: #fff; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.12); margin-bottom: 20px; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid #e0e0e0; display: flex; align-items: center; justify-content: space-between; }
        .card-header h2 { font-size: 1.1rem; font-weight: bold; color: #2c3e50; }
        .card-body { padding: 20px; }

        /* ALERTS */
        .alert { padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger  { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* BUTTONS */
        .btn { display: inline-block; padding: 8px 16px; border-radius: 4px; font-size: 0.875rem; font-weight: bold; text-decoration: none; cursor: pointer; border: none; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.85; }
        .btn-primary  { background: #3498db; color: #fff; }
        .btn-success  { background: #27ae60; color: #fff; }
        .btn-warning  { background: #f39c12; color: #fff; }
        .btn-danger   { background: #e74c3c; color: #fff; }
        .btn-secondary{ background: #95a5a6; color: #fff; }
        .btn-sm { padding: 5px 10px; font-size: 0.8rem; }

        /* FORM */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 0.875rem; font-weight: bold; color: #555; }
        .form-control { width: 100%; padding: 9px 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.9rem; color: #333; outline: none; transition: border-color 0.2s; }
        .form-control:focus { border-color: #3498db; box-shadow: 0 0 0 2px rgba(52,152,219,0.2); }
        .form-control.is-invalid { border-color: #e74c3c; }
        .invalid-feedback { font-size: 0.8rem; color: #e74c3c; margin-top: 4px; display: block; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media(max-width: 600px) { .form-row { grid-template-columns: 1fr; } }
        .form-text { font-size: 0.78rem; color: #888; margin-top: 3px; }

        /* TABLE */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        thead th { background: #2c3e50; color: #fff; padding: 11px 14px; text-align: left; font-weight: bold; white-space: nowrap; }
        tbody tr { border-bottom: 1px solid #eee; }
        tbody tr:hover { background: #f9f9f9; }
        tbody td { padding: 10px 14px; vertical-align: middle; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: bold; }
        .badge-blue { background: #d6eaf8; color: #1a5276; }
        .badge-green { background: #d5f5e3; color: #1e8449; }

        /* SEARCH */
        .search-form { display: flex; gap: 8px; margin-bottom: 16px; }
        .search-form input { flex: 1; padding: 8px 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.875rem; }
        .search-form button { padding: 8px 16px; background: #3498db; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .search-form a { padding: 8px 14px; background: #95a5a6; color: #fff; border-radius: 4px; text-decoration: none; font-size: 0.875rem; }

        /* DETAIL */
        .detail-table { width: 100%; border-collapse: collapse; }
        .detail-table tr { border-bottom: 1px solid #eee; }
        .detail-table td { padding: 10px 14px; font-size: 0.9rem; }
        .detail-table td:first-child { width: 160px; font-weight: bold; color: #555; background: #f9f9f9; }

        /* PAGINATION */
        .pagination { display: flex; gap: 4px; justify-content: center; margin-top: 20px; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 6px 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.875rem; text-decoration: none; color: #333; }
        .pagination a:hover { background: #3498db; color: #fff; border-color: #3498db; }
        .pagination .active { background: #3498db; color: #fff; border-color: #3498db; }
        .pagination .disabled { color: #aaa; cursor: default; }

        /* ACTIONS */
        .actions { display: flex; gap: 6px; }

        /* STAT CARDS */
        .stat-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); padding: 18px; text-align: center; border-top: 4px solid #3498db; }
        .stat-card .num { font-size: 2rem; font-weight: bold; color: #2c3e50; }
        .stat-card .lbl { font-size: 0.8rem; color: #888; margin-top: 4px; }

        /* PAGE TITLE */
        .page-title { font-size: 1.4rem; font-weight: bold; color: #2c3e50; margin-bottom: 6px; }
        .page-subtitle { font-size: 0.875rem; color: #888; margin-bottom: 20px; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="<?php echo e(route('mahasiswas.index')); ?>" class="navbar-brand">📚 CRUD Mahasiswa</a>
    <div class="navbar-nav">
        <a href="<?php echo e(route('mahasiswas.index')); ?>">Daftar</a>
        <a href="<?php echo e(route('mahasiswas.create')); ?>">+ Tambah</a>
    </div>
</nav>

<div class="container">

    <?php if(session('success')): ?>
        <div class="alert alert-success">✅ <?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger">❌ <?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

</div>

</body>
</html>
<?php /**PATH C:\Users\lapto\Documents\SEMESTER 4\workshop laravel\crud\crud_mahasiswa_laravel12\crud_simple\resources\views/layouts/app.blade.php ENDPATH**/ ?>