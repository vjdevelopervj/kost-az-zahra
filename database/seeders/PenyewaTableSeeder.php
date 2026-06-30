<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PenyewaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('penyewa')->delete();
        
        \DB::table('penyewa')->insert(array (
            0 => 
            array (
                'id_penyewa' => 32,
                'nama' => 'Sayur Kangkung',
                'no_hp' => '123123123123',
                'alamat' => 'Kebun Pak Suripto',
                'status_penyewa' => 'nonaktif',
            ),
            1 => 
            array (
                'id_penyewa' => 33,
                'nama' => 'Sayur Bayam',
                'no_hp' => '123123123123',
                'alamat' => 'Kebun Pak Jayadi',
                'status_penyewa' => 'nonaktif',
            ),
            2 => 
            array (
                'id_penyewa' => 34,
                'nama' => 'Sayur Sawi',
                'no_hp' => '354345345345',
                'alamat' => 'Kebun Pak Udin',
                'status_penyewa' => 'nonaktif',
            ),
            3 => 
            array (
                'id_penyewa' => 35,
                'nama' => 'Sayur Paku',
                'no_hp' => '678678678678',
                'alamat' => 'Kebun Pak Udin',
                'status_penyewa' => 'nonaktif',
            ),
            4 => 
            array (
                'id_penyewa' => 36,
                'nama' => 'Sayur Brocoli',
                'no_hp' => '123098345876',
                'alamat' => 'Kebun Pak Samsul',
                'status_penyewa' => 'nonaktif',
            ),
            5 => 
            array (
                'id_penyewa' => 37,
                'nama' => 'Kacang Panjang',
                'no_hp' => '987345982345',
                'alamat' => 'Kebun Pak Ahmed',
                'status_penyewa' => 'nonaktif',
            ),
            6 => 
            array (
                'id_penyewa' => 38,
                'nama' => 'Labu',
                'no_hp' => '345978234987',
                'alamat' => 'Kebun Pak Joyo',
                'status_penyewa' => 'nonaktif',
            ),
            7 => 
            array (
                'id_penyewa' => 39,
                'nama' => 'Kacang Polong',
                'no_hp' => '123876345876',
                'alamat' => 'Bekasi',
                'status_penyewa' => 'nonaktif',
            ),
            8 => 
            array (
                'id_penyewa' => 40,
                'nama' => 'Nila Goreng',
                'no_hp' => '123098345876',
                'alamat' => 'Cikampek',
                'status_penyewa' => 'nonaktif',
            ),
            9 => 
            array (
                'id_penyewa' => 41,
                'nama' => 'Koi Goreng',
                'no_hp' => '675876345876',
                'alamat' => 'Kolam Pak Jamal',
                'status_penyewa' => 'nonaktif',
            ),
            10 => 
            array (
                'id_penyewa' => 42,
                'nama' => 'Nasi Kentang',
                'no_hp' => '3485384836',
                'alamat' => 'Warung Pak Lurah',
                'status_penyewa' => 'nonaktif',
            ),
            11 => 
            array (
                'id_penyewa' => 43,
                'nama' => 'Torpedo Sapi',
                'no_hp' => '345876234098',
                'alamat' => 'Sapi Pak Amir',
                'status_penyewa' => 'nonaktif',
            ),
            12 => 
            array (
                'id_penyewa' => 44,
                'nama' => 'Tempura',
                'no_hp' => '3453486234298',
                'alamat' => 'Dari Warung Pak Juki Di Jepang',
                'status_penyewa' => 'nonaktif',
            ),
            13 => 
            array (
                'id_penyewa' => 45,
                'nama' => 'Jangkrik Goreng',
                'no_hp' => '456678345678',
                'alamat' => 'Cikampek',
                'status_penyewa' => 'nonaktif',
            ),
            14 => 
            array (
                'id_penyewa' => 46,
                'nama' => 'Developer',
                'no_hp' => '085716663288',
                'alamat' => 'Kikus',
                'status_penyewa' => 'nonaktif',
            ),
            15 => 
            array (
                'id_penyewa' => 47,
                'nama' => 'Samsudin',
                'no_hp' => '082286699285',
                'alamat' => 'TENJOOOOOOO TEMENNYA TUBAGUS',
                'status_penyewa' => 'nonaktif',
            ),
            16 => 
            array (
                'id_penyewa' => 48,
                'nama' => 'developer',
                'no_hp' => '085716663288',
                'alamat' => 'Ciater',
                'status_penyewa' => 'nonaktif',
            ),
            17 => 
            array (
                'id_penyewa' => 49,
                'nama' => 'Nasi Developer',
                'no_hp' => '085716663288',
                'alamat' => 'Ciater',
                'status_penyewa' => 'nonaktif',
            ),
            18 => 
            array (
                'id_penyewa' => 50,
                'nama' => 'Nasi Iga Bakar',
                'no_hp' => '123345123345',
                'alamat' => 'Kampus Viktor',
                'status_penyewa' => 'aktif',
            ),
            19 => 
            array (
                'id_penyewa' => 51,
                'nama' => 'Bakar Bakar',
                'no_hp' => '234345234345',
                'alamat' => 'Bakarang',
                'status_penyewa' => 'aktif',
            ),
            20 => 
            array (
                'id_penyewa' => 52,
                'nama' => 'Fathur',
                'no_hp' => '234345324234',
                'alamat' => 'Bekasi',
                'status_penyewa' => 'aktif',
            ),
            21 => 
            array (
                'id_penyewa' => 53,
                'nama' => 'Kan',
                'no_hp' => '56345456234',
                'alamat' => 'makan',
                'status_penyewa' => 'aktif',
            ),
            22 => 
            array (
                'id_penyewa' => 54,
                'nama' => 'kabakdfbaksdbf',
                'no_hp' => '34534345345',
                'alamat' => 'efefawerf',
                'status_penyewa' => 'nonaktif',
            ),
            23 => 
            array (
                'id_penyewa' => 55,
                'nama' => 'Ikan Knanannt',
                'no_hp' => '3453453563',
                'alamat' => 'asfasdfasfd',
                'status_penyewa' => 'nonaktif',
            ),
            24 => 
            array (
                'id_penyewa' => 56,
                'nama' => 'makanan lele',
                'no_hp' => '23443552341',
                'alamat' => 'empang pak yasin',
                'status_penyewa' => 'nonaktif',
            ),
            25 => 
            array (
                'id_penyewa' => 57,
                'nama' => 'Nenek GIla',
                'no_hp' => '081947310523',
                'alamat' => 'Kost Kamal',
                'status_penyewa' => 'nonaktif',
            ),
            26 => 
            array (
                'id_penyewa' => 58,
                'nama' => 'Bini Diaz',
                'no_hp' => '081947310523',
                'alamat' => 'Depok',
                'status_penyewa' => 'aktif',
            ),
        ));
        
        
    }
}