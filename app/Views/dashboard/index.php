<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <?php foreach ($stats as $s): ?>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-<?= esc($s['warna']) ?>">
                <div class="inner">
                    <h3><?= esc((string) $s['nilai']) ?></h3>
                    <p><?= esc($s['label']) ?></p>
                </div>
                <div class="icon"><i class="fas <?= esc($s['icon']) ?>"></i></div>
                <a href="#" class="small-box-footer">Selengkapnya <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title"><i class="far fa-calendar-alt mr-1"></i> Jadwal Kuliah</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-hover text-nowrap mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Ruang</th>
                    <th>Kd MK</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Jenis</th>
                    <th>Kode Kelas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $j): ?>
                    <tr>
                        <td><?= esc($j['hari']) ?></td>
                        <td><?= esc($j['mulai']) ?></td>
                        <td><?= esc($j['selesai']) ?></td>
                        <td><?= esc($j['ruang']) ?></td>
                        <td><?= esc($j['kd_mk']) ?></td>
                        <td><?= esc($j['matkul']) ?></td>
                        <td><?= esc($j['dosen']) ?></td>
                        <td>
                            <span class="badge <?= $j['jenis'] === 'Praktek' ? 'bg-warning' : 'bg-info' ?>">
                                <?= esc($j['jenis']) ?>
                            </span>
                        </td>
                        <td><?= esc($j['kelas']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>