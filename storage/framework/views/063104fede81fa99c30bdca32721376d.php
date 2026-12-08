<!-- Modal Kelola Kategori -->
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Kelola Kategori Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <!-- Form Tambah Kategori -->
                <h6>Tambah Kategori</h6>

                <form action="<?php echo e(route('buku.kategori.store')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control"
                            placeholder="Masukkan nama kategori" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            placeholder="Masukkan deskripsi kategori"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Kategori
                    </button>
                </form>

                <hr>

                <!-- Daftar Kategori -->
                <h6>Daftar Kategori</h6>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e($kategori->nama_kategori); ?></td>
                                    <td><?php echo e($kategori->deskripsi ?? '-'); ?></td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <button type="button" class="btn btn-warning btn-sm"
                                            data-edit-target="#editKategori<?php echo e($kategori->id); ?>">
                                            Edit
                                        </button>

                                        <!-- Tombol Hapus -->
                                        <form action="<?php echo e(route('buku.kategori.destroy', $kategori->id)); ?>" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Belum ada kategori.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>


<!-- Modal Edit Kategori -->
<?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="editKategori<?php echo e($kategori->id); ?>" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Kategori</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="<?php echo e(route('buku.kategori.update', $kategori->id)); ?>" method="POST">

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Nama Kategori -->
                        <div class="mb-4">
                            <label class="form-label">Nama Kategori</label>

                            <input type="text" name="nama_kategori" class="form-control"
                                value="<?php echo e($kategori->nama_kategori); ?>" required>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label class="form-label">Deskripsi</label>

                            <textarea name="deskripsi" class="form-control"><?php echo e($kategori->deskripsi); ?></textarea>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>

                        </div>

                    </form>
                </div>

            </div>
        </div>

    </div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<!-- JavaScript untuk membuka modal edit -->
<script>
    document.addEventListener('click', function (event) {

        const tombol = event.target.closest('[data-edit-target]');

        if (!tombol) return;

        const target = tombol.getAttribute('data-edit-target');
        const modalKelola = document.getElementById('modalKategori');
        const modalEdit = document.querySelector(target);

        // Tutup modal kelola kategori terlebih dahulu
        const instanceKelola = bootstrap.Modal.getOrCreateInstance(modalKelola);

        modalKelola.addEventListener('hidden.bs.modal', function bukaEdit() {

            // Buka modal edit setelah modal kelola tertutup
            const instanceEdit = bootstrap.Modal.getOrCreateInstance(modalEdit);
            instanceEdit.show();

            modalKelola.removeEventListener('hidden.bs.modal', bukaEdit);

        });

        instanceKelola.hide();

    });
</script><?php /**PATH C:\laragon\www\eloRom\resources\views/pages/buku/kategori_kelola.blade.php ENDPATH**/ ?>