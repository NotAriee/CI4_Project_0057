<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= base_url($user['foto']) ?>" alt="Foto profil">
                </div>
                <h3 class="profile-username text-center"><?= esc($mahasiswa['nama']) ?></h3>
                <p class="text-muted text-center"><?= esc($mahasiswa['prodi']) ?></p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item"><b>NIM</b> <span class="float-right"><?= esc($mahasiswa['nim']) ?></span></li>
                    <li class="list-group-item"><b>Angkatan</b> <span class="float-right"><?= esc($mahasiswa['angkatan']) ?></span></li>
                    <li class="list-group-item"><b>Semester</b> <span class="float-right"><?= esc((string) $mahasiswa['semester']) ?></span></li>
                </ul>
                <a href="mailto:<?= esc($mahasiswa['email'], 'attr') ?>" class="btn btn-primary btn-block">
                    <i class="fas fa-envelope mr-1"></i> Kirim Email
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-2">
                <h3 class="card-title p-2"><i class="fas fa-id-card mr-1"></i> Data Mahasiswa</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <tbody>
                        <tr><th style="width:30%">Nama Lengkap</th><td><?= esc($mahasiswa['nama']) ?></td></tr>
                        <tr><th>NIM</th><td><?= esc($mahasiswa['nim']) ?></td></tr>
                        <tr><th>Program Studi</th><td><?= esc($mahasiswa['prodi']) ?></td></tr>
                        <tr><th>Fakultas</th><td><?= esc($mahasiswa['fakultas']) ?></td></tr>
                        <tr><th>Angkatan</th><td><?= esc($mahasiswa['angkatan']) ?></td></tr>
                        <tr><th>Semester</th><td><?= esc((string) $mahasiswa['semester']) ?></td></tr>
                        <tr><th>Email</th><td><?= esc($mahasiswa['email']) ?></td></tr>
                        <tr><th>No. Telepon</th><td><?= esc($mahasiswa['telepon']) ?></td></tr>
                        <tr><th>Alamat</th><td><?= esc($mahasiswa['alamat']) ?></td></tr>
                        <tr><th>Dosen Pembimbing Akademik</th><td><?= esc($mahasiswa['dosen_pa']) ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
