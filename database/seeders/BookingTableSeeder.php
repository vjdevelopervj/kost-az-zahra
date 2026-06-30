<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BookingTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('booking')->delete();
        
        \DB::table('booking')->insert(array (
            0 => 
            array (
                'id_booking' => 18,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-20',
                'tanggal_masuk' => '2026-06-20',
                'status_booking' => 'approved',
                'id_penyewa' => 32,
                'id_kamar' => 20,
                'id_admin' => NULL,
            ),
            1 => 
            array (
                'id_booking' => 19,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-20',
                'tanggal_masuk' => '2026-06-20',
                'status_booking' => 'approved',
                'id_penyewa' => 33,
                'id_kamar' => 1,
                'id_admin' => NULL,
            ),
            2 => 
            array (
                'id_booking' => 20,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-20',
                'tanggal_masuk' => '2026-06-20',
                'status_booking' => 'approved',
                'id_penyewa' => 34,
                'id_kamar' => 2,
                'id_admin' => NULL,
            ),
            3 => 
            array (
                'id_booking' => 21,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-20',
                'tanggal_masuk' => '2026-06-20',
                'status_booking' => 'approved',
                'id_penyewa' => 35,
                'id_kamar' => 19,
                'id_admin' => NULL,
            ),
            4 => 
            array (
                'id_booking' => 22,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-20',
                'tanggal_masuk' => '2026-06-20',
                'status_booking' => 'approved',
                'id_penyewa' => 36,
                'id_kamar' => 11,
                'id_admin' => NULL,
            ),
            5 => 
            array (
                'id_booking' => 23,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-20',
                'tanggal_masuk' => '2026-06-20',
                'status_booking' => 'approved',
                'id_penyewa' => 37,
                'id_kamar' => 27,
                'id_admin' => NULL,
            ),
            6 => 
            array (
                'id_booking' => 24,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-20',
                'tanggal_masuk' => '2026-06-20',
                'status_booking' => 'approved',
                'id_penyewa' => 38,
                'id_kamar' => 9,
                'id_admin' => NULL,
            ),
            7 => 
            array (
                'id_booking' => 25,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-21',
                'tanggal_masuk' => '2026-06-21',
                'status_booking' => 'approved',
                'id_penyewa' => 39,
                'id_kamar' => 18,
                'id_admin' => NULL,
            ),
            8 => 
            array (
                'id_booking' => 26,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-21',
                'tanggal_masuk' => '2026-06-21',
                'status_booking' => 'approved',
                'id_penyewa' => 40,
                'id_kamar' => 16,
                'id_admin' => NULL,
            ),
            9 => 
            array (
                'id_booking' => 27,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-21',
                'tanggal_masuk' => '2026-06-21',
                'status_booking' => 'approved',
                'id_penyewa' => 41,
                'id_kamar' => 15,
                'id_admin' => NULL,
            ),
            10 => 
            array (
                'id_booking' => 28,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-21',
                'tanggal_masuk' => '2026-06-21',
                'status_booking' => 'approved',
                'id_penyewa' => 42,
                'id_kamar' => 10,
                'id_admin' => NULL,
            ),
            11 => 
            array (
                'id_booking' => 29,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-21',
                'tanggal_masuk' => '2026-06-21',
                'status_booking' => 'approved',
                'id_penyewa' => 43,
                'id_kamar' => 8,
                'id_admin' => NULL,
            ),
            12 => 
            array (
                'id_booking' => 30,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-21',
                'tanggal_masuk' => '2026-06-21',
                'status_booking' => 'approved',
                'id_penyewa' => 44,
                'id_kamar' => 7,
                'id_admin' => NULL,
            ),
            13 => 
            array (
                'id_booking' => 31,
                'kode_booking' => NULL,
                'tanggal_booking' => '2026-06-21',
                'tanggal_masuk' => '2026-06-21',
                'status_booking' => 'approved',
                'id_penyewa' => 45,
                'id_kamar' => 17,
                'id_admin' => NULL,
            ),
            14 => 
            array (
                'id_booking' => 32,
                'kode_booking' => 'BK-81635',
                'tanggal_booking' => '2026-06-22',
                'tanggal_masuk' => '2026-06-22',
                'status_booking' => 'cancelled',
                'id_penyewa' => 46,
                'id_kamar' => 6,
                'id_admin' => NULL,
            ),
            15 => 
            array (
                'id_booking' => 33,
                'kode_booking' => 'BK-21861',
                'tanggal_booking' => '2026-06-23',
                'tanggal_masuk' => '2026-06-23',
                'status_booking' => 'approved',
                'id_penyewa' => 47,
                'id_kamar' => 3,
                'id_admin' => NULL,
            ),
            16 => 
            array (
                'id_booking' => 34,
                'kode_booking' => 'BK-26654',
                'tanggal_booking' => '2026-06-24',
                'tanggal_masuk' => '2026-06-24',
                'status_booking' => 'approved',
                'id_penyewa' => 48,
                'id_kamar' => 4,
                'id_admin' => NULL,
            ),
            17 => 
            array (
                'id_booking' => 35,
                'kode_booking' => 'BK-99370',
                'tanggal_booking' => '2026-06-24',
                'tanggal_masuk' => '2026-06-24',
                'status_booking' => 'cancelled',
                'id_penyewa' => 49,
                'id_kamar' => 6,
                'id_admin' => NULL,
            ),
            18 => 
            array (
                'id_booking' => 36,
                'kode_booking' => 'BK-61087',
                'tanggal_booking' => '2026-06-29',
                'tanggal_masuk' => '2026-06-29',
                'status_booking' => 'approved',
                'id_penyewa' => 50,
                'id_kamar' => 20,
                'id_admin' => NULL,
            ),
            19 => 
            array (
                'id_booking' => 37,
                'kode_booking' => 'BK-98600',
                'tanggal_booking' => '2026-06-29',
                'tanggal_masuk' => '2026-06-29',
                'status_booking' => 'approved',
                'id_penyewa' => 51,
                'id_kamar' => 19,
                'id_admin' => NULL,
            ),
            20 => 
            array (
                'id_booking' => 38,
                'kode_booking' => 'BK-88859',
                'tanggal_booking' => '2026-06-29',
                'tanggal_masuk' => '2026-06-29',
                'status_booking' => 'approved',
                'id_penyewa' => 52,
                'id_kamar' => 18,
                'id_admin' => NULL,
            ),
            21 => 
            array (
                'id_booking' => 39,
                'kode_booking' => 'BK-79570',
                'tanggal_booking' => '2026-06-29',
                'tanggal_masuk' => '2026-06-29',
                'status_booking' => 'approved',
                'id_penyewa' => 53,
                'id_kamar' => 17,
                'id_admin' => NULL,
            ),
            22 => 
            array (
                'id_booking' => 40,
                'kode_booking' => 'BK-50545',
                'tanggal_booking' => '2026-06-29',
                'tanggal_masuk' => '2026-06-29',
                'status_booking' => 'rejected',
                'id_penyewa' => 54,
                'id_kamar' => 16,
                'id_admin' => NULL,
            ),
            23 => 
            array (
                'id_booking' => 41,
                'kode_booking' => 'BK-33804',
                'tanggal_booking' => '2026-06-29',
                'tanggal_masuk' => '2026-06-29',
                'status_booking' => 'rejected',
                'id_penyewa' => 55,
                'id_kamar' => 16,
                'id_admin' => NULL,
            ),
            24 => 
            array (
                'id_booking' => 42,
                'kode_booking' => 'BK-83673',
                'tanggal_booking' => '2026-06-30',
                'tanggal_masuk' => '2026-06-30',
                'status_booking' => 'pending',
                'id_penyewa' => 56,
                'id_kamar' => 1,
                'id_admin' => NULL,
            ),
            25 => 
            array (
                'id_booking' => 43,
                'kode_booking' => 'BK-44760',
                'tanggal_booking' => '2026-06-30',
                'tanggal_masuk' => '2026-06-30',
                'status_booking' => 'rejected',
                'id_penyewa' => 57,
                'id_kamar' => 2,
                'id_admin' => NULL,
            ),
            26 => 
            array (
                'id_booking' => 44,
                'kode_booking' => 'BK-79084',
                'tanggal_booking' => '2026-06-30',
                'tanggal_masuk' => '2026-06-30',
                'status_booking' => 'approved',
                'id_penyewa' => 58,
                'id_kamar' => 2,
                'id_admin' => NULL,
            ),
        ));
        
        
    }
}