

<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Controls -->
        <div class="table-header-control">
            <h4>Daftar Buku</h4>

            <div class="d-flex gap-2">
                <!-- Tombol Kelola Kategori -->
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalKategori">
                    <i class="bi bi-tags"></i> Kelola Kategori
                </button>

                <!-- Tombol Tambah Buku -->
                <a href="<?php echo e(route('buku.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Tambah Buku
                </a>
            </div>
        </div>

        <!-- Responsive Table Wrapper -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($key->judul); ?></td>
                            <td><?php echo e($key->penulis); ?></td>
                            <td><?php echo e($key->penerbit ?? '-'); ?></td>
                            <td><?php echo e($key->tahun_terbit ?? '-'); ?></td>

                            <!-- Mengambil kategori melalui relasi Eloquent -->
                            <td><?php echo e($key->kategori->nama_kategori ?? '-'); ?></td>

                            <td><?php echo e($key->stok); ?></td>

                            <td>
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit<?php echo e($key->id); ?>">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#hapusModal<?php echo e($key->id); ?>">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data buku.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php echo $__env->make('pages.buku.buku_edit', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('component.modals.buku_hapus', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('pages.buku.kategori_kelola', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\eloRom\resources\views/pages/buku/buku.blade.php ENDPATH**/ ?>