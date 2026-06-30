<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PembayaranTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pembayaran')->delete();
        
        \DB::table('pembayaran')->insert(array (
            0 => 
            array (
                'id_pembayaran' => 17,
                'id_booking' => 18,
                'tanggal_pembayaran' => '2026-06-20',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            1 => 
            array (
                'id_pembayaran' => 18,
                'id_booking' => 19,
                'tanggal_pembayaran' => '2026-06-20',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            2 => 
            array (
                'id_pembayaran' => 19,
                'id_booking' => 20,
                'tanggal_pembayaran' => '2026-06-20',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            3 => 
            array (
                'id_pembayaran' => 20,
                'id_booking' => 21,
                'tanggal_pembayaran' => '2026-06-20',
                'jumlah_dibayar' => '180000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            4 => 
            array (
                'id_pembayaran' => 21,
                'id_booking' => 22,
                'tanggal_pembayaran' => '2026-06-20',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            5 => 
            array (
                'id_pembayaran' => 22,
                'id_booking' => 23,
                'tanggal_pembayaran' => '2026-06-20',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            6 => 
            array (
                'id_pembayaran' => 23,
                'id_booking' => 24,
                'tanggal_pembayaran' => '2026-06-20',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            7 => 
            array (
                'id_pembayaran' => 24,
                'id_booking' => 25,
                'tanggal_pembayaran' => '2026-06-21',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            8 => 
            array (
                'id_pembayaran' => 25,
                'id_booking' => 26,
                'tanggal_pembayaran' => '2026-06-21',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            9 => 
            array (
                'id_pembayaran' => 26,
                'id_booking' => 27,
                'tanggal_pembayaran' => '2026-06-21',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            10 => 
            array (
                'id_pembayaran' => 27,
                'id_booking' => 28,
                'tanggal_pembayaran' => '2026-06-21',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            11 => 
            array (
                'id_pembayaran' => 28,
                'id_booking' => 29,
                'tanggal_pembayaran' => '2026-06-21',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            12 => 
            array (
                'id_pembayaran' => 29,
                'id_booking' => 30,
                'tanggal_pembayaran' => '2026-06-21',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            13 => 
            array (
                'id_pembayaran' => 30,
                'id_booking' => 31,
                'tanggal_pembayaran' => '2026-06-21',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            14 => 
            array (
                'id_pembayaran' => 31,
                'id_booking' => 32,
                'tanggal_pembayaran' => '2026-06-22',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'refund_pending',
            ),
            15 => 
            array (
                'id_pembayaran' => 32,
                'id_booking' => 33,
                'tanggal_pembayaran' => '2026-06-23',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            16 => 
            array (
                'id_pembayaran' => 33,
                'id_booking' => 34,
                'tanggal_pembayaran' => '2026-06-24',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            17 => 
            array (
                'id_pembayaran' => 34,
                'id_booking' => 35,
                'tanggal_pembayaran' => '2026-06-24',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'refund_pending',
            ),
            18 => 
            array (
                'id_pembayaran' => 35,
                'id_booking' => 36,
                'tanggal_pembayaran' => '2026-06-29',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            19 => 
            array (
                'id_pembayaran' => 36,
                'id_booking' => 37,
                'tanggal_pembayaran' => '2026-06-29',
                'jumlah_dibayar' => '180000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            20 => 
            array (
                'id_pembayaran' => 37,
                'id_booking' => 38,
                'tanggal_pembayaran' => '2026-06-29',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            21 => 
            array (
                'id_pembayaran' => 38,
                'id_booking' => 39,
                'tanggal_pembayaran' => '2026-06-29',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
            22 => 
            array (
                'id_pembayaran' => 39,
                'id_booking' => 40,
                'tanggal_pembayaran' => '2026-06-29',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'gagal',
            ),
            23 => 
            array (
                'id_pembayaran' => 40,
                'id_booking' => 41,
                'tanggal_pembayaran' => '2026-06-29',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'gagal',
            ),
            24 => 
            array (
                'id_pembayaran' => 41,
                'id_booking' => 42,
                'tanggal_pembayaran' => '2026-06-30',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'pending',
            ),
            25 => 
            array (
                'id_pembayaran' => 42,
                'id_booking' => 43,
                'tanggal_pembayaran' => '2026-06-30',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'gagal',
            ),
            26 => 
            array (
                'id_pembayaran' => 43,
                'id_booking' => 44,
                'tanggal_pembayaran' => '2026-06-30',
                'jumlah_dibayar' => '150000',
                'metode_pembayaran' => 'QRIS',
                'status_pembayaran' => 'lunas',
            ),
        ));
        
        
    }
}