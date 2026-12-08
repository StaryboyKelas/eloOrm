

<?php $__env->startSection('content'); ?>

    <div class="table-card-custom">

        <!-- Header Dashboard -->
        <div class="table-header-control">
            <h4>Dashboard Perpustakaan</h4>
        </div>

        <div class="p-4">

            <!-- Ringkasan Data -->
            <div class="row g-4">

                <!-- Total Siswa -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Siswa</p>
                                    <h3 class="mb-0"><?php echo e($totalSiswa); ?></h3>
                                </div>
                                <i class="bi bi-people fs-1 text-primary"></i>
                            </div>
                            <small class="text-muted">Jumlah siswa terdaftar</small>
                        </div>
                    </div>
                </div>

                <!-- Total Buku -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Buku</p>
                                    <h3 class="mb-0"><?php echo e($totalBuku); ?></h3>
                                </div>
                                <i class="bi bi-book fs-1 text-success"></i>
                            </div>
                            <small class="text-muted">Jumlah judul buku</small>
                        </div>
                    </div>
                </div>

                <!-- Total Stok -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Stok Buku</p>
                                    <h3 class="mb-0"><?php echo e($totalStok); ?></h3>
                                </div>
                                <i class="bi bi-box-seam fs-1 text-warning"></i>
                            </div>
                            <small class="text-muted">Jumlah seluruh stok tersedia</small>
                        </div>
                    </div>
                </div>

                <!-- Total Kategori -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Kategori</p>
                                    <h3 class="mb-0"><?php echo e($totalKategori); ?></h3>
                                </div>
                                <i class="bi bi-tags fs-1 text-info"></i>
                            </div>
                            <small class="text-muted">Jumlah kategori buku</small>
                        </div>
                    </div>
                </div>

                <!-- Peminjaman Aktif -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Sedang Dipinjam</p>
                                    <h3 class="mb-0"><?php echo e($peminjamanAktif); ?></h3>
                                </div>
                                <i class="bi bi-journal-arrow-up fs-1 text-danger"></i>
                            </div>
                            <small class="text-muted">Transaksi belum selesai</small>
                        </div>
                    </div>
                </div>

                <!-- Peminjaman Selesai -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Sudah Dikembalikan</p>
                                    <h3 class="mb-0"><?php echo e($peminjamanSelesai); ?></h3>
                                </div>
                                <i class="bi bi-journal-check fs-1 text-success"></i>
                            </div>
                            <small class="text-muted">Transaksi selesai</small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Informasi -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h5>
                        <i class="bi bi-info-circle text-primary"></i>
                        Selamat Datang!
                    </h5>
                    <p class="text-muted mb-0">
                        Selamat datang di Sistem Informasi Perpustakaan.
                        Melalui dashboard ini, kamu dapat melihat ringkasan
                        data siswa, buku, kategori, dan aktivitas peminjaman.
                    </p>
                </div>
            </div>

            <!-- Relasi Database -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">

                    <h5 class="mb-3">
                        <i class="bi bi-diagram-3 text-primary"></i>
                        Relasi Database
                    </h5>

                    <p class="text-muted">
                        Database Sistem Informasi Perpustakaan memiliki
                        tiga jenis relasi, yaitu One to One, One to Many,
                        dan Many to Many.
                    </p>

                    <div class="row g-3">

                        <!-- Relasi One to One -->
                        <div class="col-md-4">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <h6 class="text-primary">
                                        One to One
                                    </h6>

                                    <h5>Siswa - Kartu Anggota</h5>

                                    <p class="text-muted">
                                        Satu siswa memiliki satu kartu anggota,
                                        dan satu kartu anggota hanya dimiliki
                                        oleh satu siswa.
                                    </p>

                                    <span class="badge bg-primary">
                                        siswas ↔ kartu_anggotas
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Relasi One to Many -->
                        <div class="col-md-4">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <h6 class="text-success">
                                        One to Many
                                    </h6>

                                    <h5>Kategori - Buku</h5>

                                    <p class="text-muted">
                                        Satu kategori dapat memiliki banyak buku,
                                        sedangkan satu buku hanya memiliki
                                        satu kategori.
                                    </p>

                                    <span class="badge bg-success">
                                        kategoris → bukus
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Relasi Many to Many -->
                        <div class="col-md-4">
                            <div class="card border h-100">
                                <div class="card-body">
                                    <h6 class="text-info">
                                        Many to Many
                                    </h6>

                                    <h5>Peminjaman - Buku</h5>

                                    <p class="text-muted">
                                        Satu transaksi peminjaman dapat memiliki
                                        banyak buku, dan satu buku dapat tercatat
                                        dalam banyak transaksi peminjaman.
                                    </p>

                                    <span class="badge bg-info">
                                        peminjamen ↔ bukus
                                    </span>

                                    <small class="text-muted d-block mt-2">
                                        Tabel penghubung:
                                        detail_peminjamen
                                    </small>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Daftar Tabel Database -->
                    <h6 class="mt-4 mb-3">Daftar Tabel Database</h6>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Tabel</th>
                                    <th>Fungsi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>siswas</td>
                                    <td>Menyimpan data siswa</td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>kartu_anggotas</td>
                                    <td>Menyimpan data kartu anggota</td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>kategoris</td>
                                    <td>Menyimpan kategori buku</td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>bukus</td>
                                    <td>Menyimpan data buku dan stok</td>
                                </tr>

                                <tr>
                                    <td>5</td>
                                    <td>peminjamen</td>
                                    <td>Menyimpan transaksi peminjaman</td>
                                </tr>

                                <tr>
                                    <td>6</td>
                                    <td>detail_peminjamen</td>
                                    <td>Menghubungkan peminjaman dengan buku</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\eloRom\resources\views/pages/index.blade.php ENDPATH**/ ?>