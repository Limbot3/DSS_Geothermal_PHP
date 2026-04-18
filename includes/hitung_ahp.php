<?php
// includes/hitung_ahp.php

function hitungSkorAHP($semua_data) {
    if (empty($semua_data)) {
        return [];
    }

    // Bobot kriteria hasil matriks perbandingan berpasangan AHP Anda
    $bobot = [
        'patahan' => 0.185,
        'pemukiman' => 0.412,
        'sumber_air' => 0.268,
        'lahan' => 0.135
    ];

    // Ekstrak nilai mentah untuk mencari Min dan Max secara dinamis
    $patahan_vals = array_column($semua_data, 'patahan');
    $pemukiman_vals = array_column($semua_data, 'pemukiman');
    $sumber_air_vals = array_column($semua_data, 'sumber_air');
    $lahan_vals = array_column($semua_data, 'lahan');

    $min_patahan = min($patahan_vals); $max_patahan = max($patahan_vals);
    $min_pemukiman = min($pemukiman_vals); $max_pemukiman = max($pemukiman_vals);
    $min_sumber_air = min($sumber_air_vals); $max_sumber_air = max($sumber_air_vals);
    $min_lahan = min($lahan_vals); $max_lahan = max($lahan_vals);

    $hasil_kalkulasi = [];

    foreach ($semua_data as $data) {
        // Normalisasi 
        // Jika nilai max dan min sama (misal baru ada 1 lokasi), norm = 1
        $norm_patahan = ($max_patahan == $min_patahan) ? 1 : ($data['patahan'] - $min_patahan) / ($max_patahan - $min_patahan);
        $norm_pemukiman = ($max_pemukiman == $min_pemukiman) ? 1 : ($data['pemukiman'] - $min_pemukiman) / ($max_pemukiman - $min_pemukiman);
        $norm_sumber_air = ($max_sumber_air == $min_sumber_air) ? 1 : ($data['sumber_air'] - $min_sumber_air) / ($max_sumber_air - $min_sumber_air);
        $norm_lahan = ($max_lahan == $min_lahan) ? 1 : ($data['lahan'] - $min_lahan) / ($max_lahan - $min_lahan);

        // Hitung skor akhir dengan mengalikan bobot
        $skor_akhir = ($norm_patahan * $bobot['patahan']) +
                      ($norm_pemukiman * $bobot['pemukiman']) +
                      ($norm_sumber_air * $bobot['sumber_air']) +
                      ($norm_lahan * $bobot['lahan']);

        // Simpan hasil normalisasi dan skor ke dalam array data
        $data['norm_patahan'] = number_format($norm_patahan, 4);
        $data['norm_pemukiman'] = number_format($norm_pemukiman, 4);
        $data['norm_sumber_air'] = number_format($norm_sumber_air, 4);
        $data['norm_lahan'] = number_format($norm_lahan, 4);
        $data['skor_akhir'] = number_format($skor_akhir, 4);

        $hasil_kalkulasi[] = $data;
    }

    // Urutkan array dari skor tertinggi ke terendah (Descending) untuk mendapat Ranking
    usort($hasil_kalkulasi, function($a, $b) {
        return $b['skor_akhir'] <=> $a['skor_akhir'];
    });

    return $hasil_kalkulasi;
}
?>