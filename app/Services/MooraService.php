<?php

namespace App\Services;

use Config\Kopi;
use InvalidArgumentException;

class MooraService
{
    public function __construct(private ?Kopi $config = null)
    {
        $this->config ??= config('Kopi');
    }

    public function hitung(string $jamMinum, string $jamTidur, string $toleransi, float $waktuParuh = 5.0): array
    {
        // Waktu paruh ditetapkan oleh sistem dan tidak dapat diubah oleh user.
        $waktuParuh = 5.0;

        if (!isset($this->config->ambang[$toleransi])) {
            throw new InvalidArgumentException('Profil toleransi tidak valid.');
        }
        if ($waktuParuh <= 0) {
            throw new InvalidArgumentException('Waktu paruh harus lebih besar dari 0.');
        }

        $delta = $this->selisihJam($this->parseJam($jamMinum), $this->parseJam($jamTidur));
        $faktor = 0.5 ** ($delta / $waktuParuh);
        $ambang = $this->config->ambang[$toleransi];
        $rows = [];

        foreach ($this->config->produk as $p) {
            $residu = $p['kafein'] * $faktor;
            $rows[] = [...$p, 'harga' => $p['harga_usd'] * $this->config->kurs, 'residu' => $residu, 'status' => $residu <= $ambang ? 'Aman' : 'Tidak Aman'];
        }

        $x = array_map(fn($p) => [$p['residu'], $p['gula'], $p['volume'], $p['protein'], $p['harga']], $rows);
        $akar = [];
        for ($j = 0; $j < 5; $j++) $akar[$j] = sqrt(array_sum(array_map(fn($r) => $r[$j] ** 2, $x)));

        $normalisasi = [];
        $terbobot = [];
        foreach ($rows as $i => &$p) {
            $r = [];
            foreach ($x[$i] as $j => $value) $r[$j] = $akar[$j] ? $value / $akar[$j] : 0;
            $y = array_map(fn($value, $j) => $value * $this->config->kriteria[$j]['bobot'], $r, array_keys($r));
            $benefit = $y[2] + $y[3];
            $cost = $y[0] + $y[1] + $y[4];
            $p['yi'] = $benefit - $cost;
            $p['normalisasi'] = $r;
            $p['terbobot'] = $y;
            $normalisasi[$p['kode']] = $r;
            $terbobot[$p['kode']] = $y;
        }
        unset($p);

        usort($rows, fn($a, $b) => $b['yi'] <=> $a['yi']);
        foreach ($rows as $i => &$p) $p['peringkat'] = $i + 1;
        unset($p);
        $aman = array_values(array_filter($rows, fn($p) => $p['status'] === 'Aman'));
        foreach ($aman as $i => &$p) $p['peringkat_aman'] = $i + 1;
        unset($p);

        return [
            'rows' => $rows, 'aman' => $aman, 'delta' => $delta, 'faktor' => $faktor,
            'ambang' => $ambang, 'toleransi' => $toleransi, 'waktuParuh' => $waktuParuh,
            'matriks' => $x, 'akar' => $akar, 'normalisasi' => $normalisasi,
            'terbobot' => $terbobot, 'kriteria' => $this->config->kriteria,
        ];
    }

    public function produk(): array
    {
        return array_map(fn($p) => [...$p, 'harga' => $p['harga_usd'] * $this->config->kurs], $this->config->produk);
    }

    private function parseJam(string $value): float
    {
        $value = str_replace('.', ':', trim($value));
        if (!preg_match('/^(\d{1,2}):(\d{2})$/', $value, $m) || (int)$m[1] > 23 || (int)$m[2] > 59) {
            throw new InvalidArgumentException('Format jam harus HH:MM.');
        }
        return (int)$m[1] + ((int)$m[2] / 60);
    }

    private function selisihJam(float $mulai, float $selesai): float
    {
        return fmod($selesai - $mulai + 24, 24);
    }
}
