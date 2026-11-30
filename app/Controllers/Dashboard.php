<?php

namespace App\Controllers;

class Dashboard extends AdminBase
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'stats' => [
                ['label' => 'Mata Kuliah', 'nilai' => 8,    'icon' => 'fa-book',           'warna' => 'info'],
                ['label' => 'Total SKS',   'nilai' => 22,   'icon' => 'fa-layer-group',    'warna' => 'success'],
                ['label' => 'IPK',         'nilai' => 3.75, 'icon' => 'fa-graduation-cap', 'warna' => 'warning'],
                ['label' => 'Tugas Aktif', 'nilai' => 3,    'icon' => 'fa-tasks',          'warna' => 'danger'],
            ],
            'jadwal' => [
                ['hari' => 'Senin',  'mulai' => '07:30:00', 'selesai' => '09:10:00', 'ruang' => 'D1.1',  'kd_mk' => 'KB214', 'matkul' => 'Pemrograman Berbasis Web II',  'dosen' => 'Taufiqurrohman',            'jenis' => 'Teori',   'kelas' => '3P41'],
                ['hari' => 'Senin',  'mulai' => '09:15:00', 'selesai' => '10:55:00', 'ruang' => 'LAB 5', 'kd_mk' => 'KB214', 'matkul' => 'Pemrograman Berbasis Web II',  'dosen' => 'Taufiqurrohman',            'jenis' => 'Praktek', 'kelas' => '3P41A'],
                ['hari' => 'Senin',  'mulai' => '11:00:00', 'selesai' => '12:40:00', 'ruang' => 'C.6',   'kd_mk' => 'KB338', 'matkul' => 'Desain Sistem Informasi',      'dosen' => 'Tri Agus Setiawan, M.Kom',  'jenis' => 'Teori',   'kelas' => '3P41'],
                ['hari' => 'Selasa', 'mulai' => '09:15:00', 'selesai' => '10:55:00', 'ruang' => 'C.4',   'kd_mk' => 'KB217', 'matkul' => 'Kecerdasan Buatan',            'dosen' => 'Taryadi, M.Cs',             'jenis' => 'Teori',   'kelas' => '3P41'],
                ['hari' => 'Selasa', 'mulai' => '11:00:00', 'selesai' => '12:40:00', 'ruang' => 'C.4',   'kd_mk' => 'KB217', 'matkul' => 'Kecerdasan Buatan',            'dosen' => 'Taryadi, M.Cs',             'jenis' => 'Teori',   'kelas' => '3P41'],
                ['hari' => 'Selasa', 'mulai' => '13:00:00', 'selesai' => '14:40:00', 'ruang' => 'D1.1',  'kd_mk' => 'KB347', 'matkul' => 'Data Science',                 'dosen' => 'ARI PUTRA WIBOWO, S.KOM',   'jenis' => 'Teori',   'kelas' => '3P41'],
                ['hari' => 'Selasa', 'mulai' => '15:00:00', 'selesai' => '16:40:00', 'ruang' => 'LAB 1', 'kd_mk' => 'KB347', 'matkul' => 'Data Science',                 'dosen' => 'ARI PUTRA WIBOWO, S.KOM',   'jenis' => 'Praktek', 'kelas' => '3P41A'],
                ['hari' => 'Rabu',   'mulai' => '11:00:00', 'selesai' => '12:40:00', 'ruang' => 'B1.3',  'kd_mk' => 'KB355', 'matkul' => 'Big Data',                     'dosen' => 'Arief Soma, ST, M.Kom',     'jenis' => 'Teori',   'kelas' => '3P41'],
                ['hari' => 'Rabu',   'mulai' => '13:00:00', 'selesai' => '14:40:00', 'ruang' => 'LAB 1', 'kd_mk' => 'KB349', 'matkul' => 'Pemrograman berorientasi objek', 'dosen' => 'ANAS SYAIFUDIN, S.KOM',    'jenis' => 'Praktek', 'kelas' => '3P41A'],
                ['hari' => 'Jumat',  'mulai' => '07:30:00', 'selesai' => '09:10:00', 'ruang' => 'A1.2',  'kd_mk' => 'KB212', 'matkul' => 'Statistik',                    'dosen' => 'Era Yunianto, M.Kom',       'jenis' => 'Teori',   'kelas' => '3P41'],
                ['hari' => 'Jumat',  'mulai' => '09:15:00', 'selesai' => '10:55:00', 'ruang' => 'A1.2',  'kd_mk' => 'KB187', 'matkul' => 'Sistem Operasi',               'dosen' => 'Mosses Aidjilli, M.Kom',    'jenis' => 'Teori',   'kelas' => '3P41'],
            ],
        ];

        return $this->render('dashboard/index', $data);
    }
}