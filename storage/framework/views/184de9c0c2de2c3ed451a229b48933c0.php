

<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Controls -->
        <div class="table-header-control">
            <h4>Daftar Peminjaman</h4>
            <a href="/peminjaman/create" class="btn btn-primary">
                <i class="bi bi-plus"></i> Tambah Peminjaman
            </a>
        </div>

        <!-- Responsive Table Wrapper -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Pengembalian</th>
                        <th>Buku Dipinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($key->siswa->nama ?? '-'); ?></td>
                            <td><?php echo e($key->tanggal_pinjam); ?></td>
                            <td><?php echo e($key->tanggal_kembali); ?></td>

                            <!-- Mengambil data buku melalui Many to Many Relationship -->
                            <td>
                                <?php $__currentLoopData = $key->bukus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($buku->judul); ?> (<?php echo e($buku->pivot->jumlah); ?>)
                                    <br>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>

                            <td><?php echo e($key->status); ?></td>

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
                            <td colspan="7" class="text-center">Belum ada data peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php echo $__env->make('pages.peminjaman.peminjaman_edit', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('component.modals.peminjaman_hapus', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\eloRom\resources\views/pages/peminjaman/peminjaman.blade.php ENDPATH**/ ?>