

<?php $__env->startSection('content'); ?>
  <div class="table-card-custom">

    <!-- Header Controls -->
    <div class="table-header-control">
      <h4>Daftar Siswa</h4>
      <a href="/siswa/create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Siswa
      </a>
    </div>

    <!-- Responsive Table Wrapper -->
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>NISN</th>
            <th>Nama Siswa</th>
            <th>Jenis Kelamin</th>
            <th>Kelas</th>
            <th>Kartu Anggota</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody class="table-border-bottom-0">
          <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><?php echo e($loop->iteration); ?></td>
              <td><?php echo e($key->nisn); ?></td>
              <td><?php echo e($key->nama); ?></td>
              <td><?php echo e($key->jenis_kelamin); ?></td>
              <td><?php echo e($key->kelas); ?></td>

              <!-- Mengambil data melalui Eloquent Relationship -->
              <td>
                <?php echo e($key->kartuAnggota->nomor_kartu ?? 'Belum Ada'); ?>

              </td>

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
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <?php echo $__env->make('pages.siswa.siswa_edit', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('component.modals.siswa_hapus', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\eloRom\resources\views/pages/siswa/siswa.blade.php ENDPATH**/ ?>