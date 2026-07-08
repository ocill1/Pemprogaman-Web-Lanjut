<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * PENTING: Ganti 'transaksis' di bawah dengan nama tabel transaksi
 * kamu yang sebenarnya (misal 'transaksi', 'orders', dll), sesuaikan
 * juga posisi 'after' dengan nama kolom yang sudah ada di tabelmu.
 */
class AddPromoFieldsToTransaksis extends Migration
{
    protected $table = 'transaction';

    public function up()
    {
        $this->forge->addColumn($this->table, [
            'biaya_jasa' => [
                'type' => 'DOUBLE',
                'null' => true,
            ],
            'voucher_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'biaya_jasa',
            ],
            'diskon_voucher' => [
                'type'  => 'DOUBLE',
                'null'  => true,
                'after' => 'voucher_code',
            ],
            'free_mouse' => [
                'type'  => 'DOUBLE',
                'null'  => true,
                'after' => 'diskon_voucher',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn($this->table, [
            'biaya_jasa',
            'voucher_code',
            'diskon_voucher',
            'free_mouse',
        ]);
    }
}
