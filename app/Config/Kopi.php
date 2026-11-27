<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Kopi extends BaseConfig
{
    public array $produk = [
        ['kode' => 'K1', 'nama' => 'Bones Coffee Company Cannoli Latte', 'kafein' => 200, 'gula' => 28, 'volume' => 325, 'protein' => 7, 'harga_usd' => 3.08],
        ['kode' => 'K2', 'nama' => 'Bones Coffee Company Holy Cannoli Cold Brew Latte', 'kafein' => 255, 'gula' => 28, 'volume' => 325, 'protein' => 8, 'harga_usd' => 3.08],
        ['kode' => 'K3', 'nama' => 'La Colombe Triple Draft Latte', 'kafein' => 230, 'gula' => 15, 'volume' => 325, 'protein' => 7, 'harga_usd' => 2.83],
        ['kode' => 'K4', 'nama' => "La Colombe S'mores Draft Latte", 'kafein' => 190, 'gula' => 20, 'volume' => 325, 'protein' => 7, 'harga_usd' => 2.89],
        ['kode' => 'K5', 'nama' => 'Stella Blue Coffee Caffe Mocha Latte', 'kafein' => 190, 'gula' => 27, 'volume' => 325, 'protein' => 8, 'harga_usd' => 3.16],
        ['kode' => 'K6', 'nama' => 'Great Lakes Coffee Cold Brew Mocha Latte', 'kafein' => 160, 'gula' => 16, 'volume' => 325, 'protein' => 2, 'harga_usd' => 3.33],
        ['kode' => 'K7', 'nama' => 'Throne Sport Coffee French Vanilla Latte', 'kafein' => 150, 'gula' => 22, 'volume' => 325, 'protein' => 10, 'harga_usd' => 3.00],
        ['kode' => 'K8', 'nama' => 'La Colombe Oatmilk Vanilla Draft Latte', 'kafein' => 140, 'gula' => 9, 'volume' => 325, 'protein' => 3, 'harga_usd' => 3.17],
        ['kode' => 'K9', 'nama' => 'Wandering Bear Double Latte', 'kafein' => 140, 'gula' => 5, 'volume' => 237, 'protein' => 11, 'harga_usd' => 3.99],
        ['kode' => 'K10', 'nama' => 'Bee Keeper Coffee Caramel Latte', 'kafein' => 125, 'gula' => 11, 'volume' => 237, 'protein' => 5, 'harga_usd' => 3.75],
        ['kode' => 'K11', 'nama' => 'Death Wish Coffee Caramel Cold Brew Latte', 'kafein' => 120, 'gula' => 16, 'volume' => 325, 'protein' => 7, 'harga_usd' => 3.33],
        ['kode' => 'K12', 'nama' => 'Happy Chocolatey Chip Latte', 'kafein' => 80, 'gula' => 38, 'volume' => 325, 'protein' => 7, 'harga_usd' => 3.50],
        ['kode' => 'K13', 'nama' => 'Happy Vanilla Coffee Latte', 'kafein' => 50, 'gula' => 39, 'volume' => 325, 'protein' => 7, 'harga_usd' => 3.50],
        ['kode' => 'K14', 'nama' => 'Groundwork Coffee Organic Oat Cold Brew Latte', 'kafein' => 58, 'gula' => 5, 'volume' => 237, 'protein' => 2, 'harga_usd' => 4.50],
        ['kode' => 'K15', 'nama' => 'Loco Coffee Vanilla Latte', 'kafein' => 200, 'gula' => 0, 'volume' => 325, 'protein' => 1, 'harga_usd' => 3.17],
    ];

    public float $kurs = 18149;
    public array $ambang = ['pemula' => 50, 'terbiasa' => 100, 'kebal' => 150];
    public array $kriteria = [
        ['kode' => 'C1', 'tipe' => 'cost', 'bobot' => 0.40],
        ['kode' => 'C2', 'tipe' => 'cost', 'bobot' => 0.20],
        ['kode' => 'C3', 'tipe' => 'benefit', 'bobot' => 0.10],
        ['kode' => 'C4', 'tipe' => 'benefit', 'bobot' => 0.10],
        ['kode' => 'C5', 'tipe' => 'cost', 'bobot' => 0.20],
    ];
}
