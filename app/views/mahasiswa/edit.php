<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Data Mahasiswa</h4>
                </div>
                <div class="card-body">
                    <form action="<?= BASEURL; ?>/mahasiswa/update/<?= $data['mhs']['id']; ?>" method="POST">
                        <div class="mb-3">
                            <label for="npm" class="form-label">NPM</label>
                            <input type="number" class="form-control" id="npm" name="npm" value="<?= $data['mhs']['npm']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= $data['mhs']['nama']; ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fakultas" class="form-label">Fakultas</label>
                                <input type="text" class="form-control" id="fakultas" name="fakultas" value="<?= $data['mhs']['fakultas']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jurusan" class="form-label">Jurusan</label>
                                <select class="form-select" id="jurusan" name="jurusan" required>
                                    <option value="Teknik Informatika" <?= ($data['mhs']['jurusan'] == 'Teknik Informatika') ? 'selected' : ''; ?>>Teknik Informatika</option>
                                    <option value="Sistem Informasi" <?= ($data['mhs']['jurusan'] == 'Sistem Informasi') ? 'selected' : ''; ?>>Sistem Informasi</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Kelamin</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki" <?= ($data['mhs']['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="laki">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" <?= ($data['mhs']['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="perempuan">Perempuan</label>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="<?= BASEURL; ?>/mahasiswa" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-warning px-4">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>