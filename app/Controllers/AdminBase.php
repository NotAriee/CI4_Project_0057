<?php

namespace App\Controllers;

/**
 * Controller dasar untuk halaman admin.
 * Menyediakan helper url dan method render() yang otomatis
 * mengirim data user ke topbar & sidebar.
 */
abstract class AdminBase extends BaseController
{
    protected $helpers = ['url'];

    protected function render(string $view, array $data = []): string
    {
        $data['user'] = [
            'nama' => 'Arie Firmansyah',   // GANTI dengan nama Anda
            'nim'  => '25.240.0057',        // GANTI dengan NIM Anda
            'foto' => 'assets/img/25.240.0057.jpg',
        ];

        return view($view, $data);
    }
}
