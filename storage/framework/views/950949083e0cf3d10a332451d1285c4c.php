

<?php $__env->startSection('content'); ?>
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Siswa</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="<?php echo e(route('siswa.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <!-- Input NISN -->
                <div class="mb-4">
                    <label for="nisn" class="form-label mb-2">
                        NISN
                    </label>
                    <input type="text" class="form-control" id="nisn" name="nisn" maxlength="10" pattern="[0-9]{10}"
                        required placeholder="Masukkan NISN">
                </div>

                <!-- Input Nama Siswa -->
                <div class="mb-4">
                    <label for="nama" class="form-label mb-2">
                        Nama Siswa
                    </label>
                    <input type="text" class="form-control" id="nama" name="nama" required
                        placeholder="Masukkan nama siswa">
                </div>

                <!-- Input Jenis Kelamin -->
                <div class="mb-4">
                    <label for="jenis_kelamin" class="form-label mb-2">
                        Jenis Kelamin
                    </label>
                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <!-- Input Kelas -->
                <div class="mb-4">
                    <label for="kelas" class="form-label mb-2">
                        Kelas
                    </label>
                    <input type="text" class="form-control" id="kelas" name="kelas" required placeholder="Contoh: XI RPL 1">
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?php echo e(route('siswa.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>

            </form>
        </div>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\eloRom\resources\views/pages/siswa/siswa_tambah.blade.php ENDPATH**/ ?>