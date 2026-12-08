

<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Peminjaman</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="<?php echo e(route('peminjaman.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <!-- Pilih Siswa -->
                <div class="mb-4">
                    <label class="form-label">Nama Siswa</label>

                    <select name="siswa_id" class="form-select" required>
                        <option value="">-- Pilih Siswa --</option>

                        <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($siswa->id); ?>">
                                <?php echo e($siswa->nama); ?> - <?php echo e($siswa->nisn); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Tanggal Pinjam -->
                <div class="mb-4">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" class="form-control" required>
                </div>

                <!-- Tanggal Kembali -->
                <div class="mb-4">
                    <label class="form-label">Batas Pengembalian</label>
                    <input type="date" name="tanggal_kembali" class="form-control" required>
                </div>

                <hr>

                <!-- Daftar Buku -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Daftar Buku</h5>

                    <button type="button" class="btn btn-success btn-sm" id="tambahBuku">
                        <i class="bi bi-plus"></i> Tambah Buku
                    </button>
                </div>

                <div id="daftarBuku">

                    <!-- Pilihan Buku Pertama -->
                    <div class="row mb-3 buku-item">

                        <div class="col-md-8">
                            <label class="form-label">Buku</label>

                            <select name="buku_id[]" class="form-select" required>
                                <option value="">-- Pilih Buku --</option>

                                <?php $__currentLoopData = $bukus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($buku->id); ?>">
                                        <?php echo e($buku->judul); ?> (Stok: <?php echo e($buku->stok); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah[]" class="form-control" min="1" value="1" required>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-danger hapusBuku" disabled>
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>

                    </div>

                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="<?php echo e(route('peminjaman.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>

                </div>

            </form>
        </div>

    </div>

    <!-- JavaScript Tambah dan Hapus Pilihan Buku -->
    <script>
        const daftarBuku = document.getElementById('daftarBuku');
        const tombolTambah = document.getElementById('tambahBuku');

        // Menambahkan pilihan buku
        tombolTambah.addEventListener('click', function () {

            const bukuBaru = document.createElement('div');

            bukuBaru.classList.add('row', 'mb-3', 'buku-item');

            bukuBaru.innerHTML = `
                    <div class="col-md-8">
                        <label class="form-label">Buku</label>

                        <select name="buku_id[]" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>

                            <?php $__currentLoopData = $bukus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($buku->id); ?>">
                                    <?php echo e($buku->judul); ?> (Stok: <?php echo e($buku->stok); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah[]" class="form-control"
                            min="1" value="1" required>
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-danger hapusBuku">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                `;

            daftarBuku.appendChild(bukuBaru);

        });

        // Menghapus pilihan buku
        daftarBuku.addEventListener('click', function (event) {

            const tombolHapus = event.target.closest('.hapusBuku');

            if (tombolHapus && !tombolHapus.disabled) {
                tombolHapus.closest('.buku-item').remove();
            }

        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\eloRom\resources\views/pages/peminjaman/peminjaman_tambah.blade.php ENDPATH**/ ?>