<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Diskon_model
 *
 * Model untuk mengelola data produk dan kalkulasi diskon.
 * Menggunakan DiskonHelper untuk logika perhitungan.
 *
 * Load di Controller:
 *   $this->load->model('diskon_model');
 */
class Diskon_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('diskon');
    }

    // -----------------------------------------------------------------------

    /**
     * Ambil semua produk dari tabel `produk`.
     * Kolom minimal: id, nama, harga
     *
     * @return array
     */
    public function get_all_produk()
    {
        return $this->db->get('produk')->result_array();
    }

    // -----------------------------------------------------------------------

    /**
     * Ambil satu produk berdasarkan ID.
     *
     * @param  int    $id
     * @return array|null
     */
    public function get_produk($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('produk');
        return $query->row_array();
    }

    // -----------------------------------------------------------------------

    /**
     * Hitung diskon dari array item yang dikirim (biasanya dari form/cart).
     *
     * Format $items:
     *   [
     *     ['nama' => 'Lenovo', 'qty' => 1, 'harga' => 6299000],
     *     ['nama' => 'Vivobook', 'qty' => 3, 'harga' => 6899000],
     *   ]
     *
     * @param  array  $items
     * @param  float  $ongkir
     * @return array  Hasil dari hitung_diskon_items()
     */
    public function proses_diskon($items, $ongkir = 0)
    {
        return hitung_diskon_items($items, $ongkir);
    }

    // -----------------------------------------------------------------------

    /**
     * Hitung diskon langsung dari total harga (tanpa item detail).
     *
     * @param  float  $total_harga
     * @param  float  $ongkir
     * @return array  Hasil dari hitung_diskon()
     */
    public function proses_diskon_total($total_harga, $ongkir = 0)
    {
        return hitung_diskon($total_harga, $ongkir);
    }

    // -----------------------------------------------------------------------

    /**
     * Simpan transaksi ke tabel `transaksi`.
     * Sesuaikan nama kolom dengan skema database Anda.
     *
     * @param  array  $data  Array asosiatif kolom → nilai
     * @return int|bool      Insert ID jika berhasil, FALSE jika gagal
     */
    public function simpan_transaksi($data)
    {
        $insert = array(
            'total_harga'          => $data['total_harga'],
            'persentase_diskon'    => $data['persentase_diskon'],
            'nilai_diskon'         => $data['nilai_diskon'],
            'total_setelah_diskon' => $data['total_setelah_diskon'],
            'ongkir'               => $data['ongkir'],
            'grand_total'          => $data['grand_total'],
            'created_at'           => date('Y-m-d H:i:s'),
        );

        if ($this->db->insert('transaksi', $insert))
        {
            return $this->db->insert_id();
        }

        return FALSE;
    }
}
