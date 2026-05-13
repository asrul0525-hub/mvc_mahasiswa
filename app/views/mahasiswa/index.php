<div class="container mt-4">
    <h1 class="mb-3 text-primary">Daftar Mahasiswa</h1>
    
    <!-- Menampilkan pesan flash -->
    <div class="mb-3">
        <?php $this->flash(); ?>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <!-- Form Pencarian dan Filter -->
            <form action="<?= BASEURL; ?>/mahasiswa" method="GET" class="d-flex gap-2 p-3 bg-light border rounded shadow-sm">
                <input type="text" name="search" class="form-control" placeholder="Cari NPM atau Nama..." value="<?= $data['keyword']; ?>">
                
                <select name="jurusan" class="form-select w-50">
                    <option value="">-- Semua Jurusan --</option>
                    <option value="Teknik Informatika" <?= ($data['jurusan_pilihan'] == 'Teknik Informatika') ? 'selected' : ''; ?>>Teknik Informatika</option>
                    <option value="Sistem Informasi" <?= ($data['jurusan_pilihan'] == 'Sistem Informasi') ? 'selected' : ''; ?>>Sistem Informasi</option>
                </select>

                <button type="submit" class="btn btn-success">Cari</button>
                <a href="<?= BASEURL; ?>/mahasiswa" class="btn btn-secondary">Reset</a>
            </form>
        </div>
        <div class="col-md-4 text-end d-flex align-items-center justify-content-end gap-2">
            <!-- Fitur Export dengan sinkronisasi filter (Tersedia untuk semua role) -->
            <?php 
                $current_filters = http_build_query([
                    'search' => $data['keyword'],
                    'jurusan' => $data['jurusan_pilihan']
                ]);
            ?>
            <div class="btn-group">
                <a href="<?= BASEURL; ?>/mahasiswa/exportCSV?<?= $current_filters; ?>" class="btn btn-outline-success border-2 shadow-sm">
                    Export CSV
                </a>
                <a href="<?= BASEURL; ?>/mahasiswa/exportPDF?<?= $current_filters; ?>" class="btn btn-outline-danger border-2 shadow-sm">
                    Export PDF
                </a>
            </div>

            <!-- TOMBOL TAMBAH: Hanya untuk Admin -->
            <?php if($_SESSION['user_login']['role'] == 'admin') : ?>
                <a href="<?= BASEURL; ?>/mahasiswa/create" class="btn btn-primary shadow-sm">+ Tambah Mahasiswa</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive shadow-sm border rounded">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($data['mhs'])) : ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Data tidak ditemukan.</td>
                    </tr>
                <?php else : ?>
                    <?php $no = 1; foreach($data['mhs'] as $mhs) : ?>
                    <tr class="align-middle">
                        <td><?= $no++; ?></td>
                        <td><strong><?= $mhs['npm']; ?></strong></td>
                        <td><?= $mhs['nama']; ?></td>
                        <td><small class="text-muted"><?= $mhs['jurusan']; ?></small></td>
                        <td>
                            <span class="badge <?= ($mhs['status_id'] == 1) ? 'bg-success' : 'bg-danger'; ?>">
                                <?= ($mhs['status_id'] == 1) ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <!-- AKSI: Jika Admin tampilkan Edit & Hapus, Jika User tampilkan teks/icon terkunci -->
                            <?php if($_SESSION['user_login']['role'] == 'admin') : ?>
                                <div class="btn-group border rounded p-1 bg-white shadow-sm">
                                    <a href="<?= BASEURL; ?>/mahasiswa/edit/<?= $mhs['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="<?= BASEURL; ?>/mahasiswa/delete/<?= $mhs['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus <?= $mhs['nama']; ?>?');">Hapus</a>
                                </div>
                            <?php else : ?>
                                <span class="text-muted small"><i class="bi bi-lock-fill"></i> Read Only</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <a href="<?= BASEURL; ?>/home" class="btn btn-link text-decoration-none">← Kembali ke Home</a>
    </div>
</div>