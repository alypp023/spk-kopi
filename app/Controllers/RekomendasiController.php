<?php

namespace App\Controllers;

use App\Services\MooraService;
use CodeIgniter\HTTP\RedirectResponse;

class RekomendasiController extends BaseController
{
    public function index(): string
    {
        return view('rekomendasi/index', ['input' => ['toleransi' => 'pemula', 'jam_minum' => '20:00', 'jam_tidur' => '23:00', 'waktu_paruh' => 5]]);
    }

    public function proses(): string|RedirectResponse
    {
        $input = [
            'toleransi' => (string) $this->request->getPost('toleransi'),
            'jam_minum' => (string) $this->request->getPost('jam_minum'),
            'jam_tidur' => (string) $this->request->getPost('jam_tidur'),
            'waktu_paruh' => 5.0,
        ];

        try {
            $hasil = (new MooraService())->hitung($input['jam_minum'], $input['jam_tidur'], $input['toleransi'], $input['waktu_paruh']);
            return view('rekomendasi/hasil', compact('hasil', 'input'));
        } catch (\Throwable $e) {
            return view('rekomendasi/index', ['input' => $input, 'error' => $e->getMessage()]);
        }
    }

    public function perhitungan(): string
    {
        $input = [
            'toleransi' => (string) ($this->request->getGet('toleransi') ?: 'pemula'),
            'jam_minum' => (string) ($this->request->getGet('jam_minum') ?: '20:00'),
            'jam_tidur' => (string) ($this->request->getGet('jam_tidur') ?: '23:00'),
            'waktu_paruh' => 5.0,
        ];
        $hasil = (new MooraService())->hitung($input['jam_minum'], $input['jam_tidur'], $input['toleransi'], $input['waktu_paruh']);
        return view('rekomendasi/perhitungan', compact('hasil', 'input'));
    }

    public function produk(): string
    {
        $produk = (new MooraService())->produk();
        return view('rekomendasi/produk', compact('produk'));
    }
}
