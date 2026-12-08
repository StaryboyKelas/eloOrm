<!-- Modal Konfirmasi Hapus Peminjaman -->
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="hapusModal<?php echo e($key->id); ?>" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Isi Konfirmasi -->
                <div class="modal-body text-center py-4">

                    <h5 class="mb-4">
                        Apakah Anda yakin ingin menghapus data peminjaman ini?
                    </h5>

                    <form action="<?php echo e(route('peminjaman.destroy', $key->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <!-- Tombol Aksi -->
                        <button type="submit" class="btn btn-danger">
                            Ya
                        </button>

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Tidak
                        </button>

                    </form>

                </div>

            </div>
        </div>
    </div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH C:\laragon\www\eloRom\resources\views/component/modals/peminjaman_hapus.blade.php ENDPATH**/ ?>