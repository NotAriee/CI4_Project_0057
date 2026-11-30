<?php

namespace App\Controllers;

class Profil extends AdminBase
{
    public function index()
    {
        $data = [
            'title'     => 'Profil Mahasiswa',
            'mahasiswa' => [
                'nama'     => 'Arie Firmansyah',   
                'nim'      => '25.240.0057',        
                'prodi'    => 'Teknik Informatika',
                'fakultas' => 'Fakultas Teknik',
                'angkatan' => '2025',
                'semester' => 3,
                'email'    => 'ariefirmansyah770@gmail.com',
                'telepon'  => '0878-2675-3754',
                'alamat'   => 'Batang, Pasekaran',
                'dosen_pa' => 'Wahyu Setianto, M.Kom.',
            ],
        ];

        return $this->render('profil/index', $data);
    }
}
