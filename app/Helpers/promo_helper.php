<?php

/**
 * Helper: promo_helper.php
 * Lokasi: app/Helpers/promo_helper.php
 *
 * Berisi fungsi-fungsi untuk fitur Promo Akhir Tahun:
 * - hitung_biaya_jasa()
 * - hitung_diskon_voucher()
 * - hitung_free_mouse()
 */

if (!function_exists('hitung_biaya_jasa')) {
    /**
     * Menghitung biaya jasa (service fee).
     * <= 10.000.000 => 1%
     * >  10.000.000 => 2%
     */
    function hitung_biaya_jasa(float $total_harga): float
    {
        if ($total_harga <= 10000000) {
            return $total_harga * 0.01;
        }

        return $total_harga * 0.02;
    }
}

if (!function_exists('hitung_diskon_voucher')) {
    /**
     * Menghitung diskon dari kode voucher.
     * Kode tidak valid / kosong => diskon 0.
     */
    function hitung_diskon_voucher(float $total_harga, ?string $voucher_code): float
    {
        $daftarVoucher = [
            'PROMO2025'  => 0.10,
            'PROMO2026'  => 0.15,
            'AKHIRTAHUN' => 0.25,
        ];

        $code = strtoupper(trim((string) $voucher_code));

        if ($code === '' || !isset($daftarVoucher[$code])) {
            return 0;
        }

        return $total_harga * $daftarVoucher[$code];
    }
}

if (!function_exists('hitung_free_mouse')) {
    /**
     * Menentukan nilai hadiah free mouse.
     * Total > 15.000.000 => Rp 150.000
     * Total <= 15.000.000 => 0
     */
    function hitung_free_mouse(float $total_harga): float
    {
        return $total_harga > 15000000 ? 150000 : 0;
    }
}
