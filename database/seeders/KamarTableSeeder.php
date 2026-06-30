<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KamarTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('kamar')->delete();
        
        \DB::table('kamar')->insert(array (
            0 => 
            array (
                'id_kamar' => 1,
                'nomor_kamar' => 'A1',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Booking',
                'urutan' => 18,
                'gambar' => 'kamar/ms96002XayKKRcJNhUFJ27gwlXacIjBqX1iPczcd.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            1 => 
            array (
                'id_kamar' => 2,
                'nomor_kamar' => 'A2',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Terisi',
                'urutan' => 19,
                'gambar' => 'kamar/lfQG6L6ePMZJ8agBmR7tVKcgmcz60AdY89ddpKBi.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            2 => 
            array (
                'id_kamar' => 3,
                'nomor_kamar' => 'A3',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 20,
                'gambar' => 'kamar/S2locqlaSFISi5EZfsocAvi0sVgx4fVcKG8wFtLy.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            3 => 
            array (
                'id_kamar' => 4,
                'nomor_kamar' => 'A4',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 21,
                'gambar' => 'kamar/zAI85KlTn2zUDMvng1JanhYXvkC983hY1GOoyWLS.jpg',
                'spesifikasi' => 'Ukuran 3x4m, Dekat Dapur',
                'fasilitas' => 'Kasur, Lemari Pakaian, Kipas, Meja, Kursi',
            ),
            4 => 
            array (
                'id_kamar' => 5,
                'nomor_kamar' => 'A5',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 22,
                'gambar' => 'kamar/vyKqM1fnLtevLqhvaiAeEReJOAHVQFi1LQvCbEWb.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            5 => 
            array (
                'id_kamar' => 6,
                'nomor_kamar' => 'A6',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 11,
                'gambar' => 'kamar/ifgjbqMndI3V6peRdWfZ9SdLlLcrOTBFo0NCAqWM.jpg',
                'spesifikasi' => 'Ukuran 3x4, Menghadap Jendela',
                'fasilitas' => 'Kasur, Lemari Pakaian, Kipas, Meja',
            ),
            6 => 
            array (
                'id_kamar' => 7,
                'nomor_kamar' => 'A7',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 10,
                'gambar' => 'kamar/3RKuEQZxT74j6rJujURN1X7On0bjkZ2tNCQBj6Th.jpg',
                'spesifikasi' => 'Ukuran 3x4, Menghadap Jendela',
                'fasilitas' => 'Kasur, Lemari Pakaian, Kipas, Meja',
            ),
            7 => 
            array (
                'id_kamar' => 8,
                'nomor_kamar' => 'A8',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 9,
                'gambar' => 'kamar/H8r3ysAweOPwzApVkpzifLrK91es5lgYv99FNvLS.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            8 => 
            array (
                'id_kamar' => 9,
                'nomor_kamar' => 'A9',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 8,
                'gambar' => 'kamar/12RnyYCXB5zWBVLElJ0eDIkU8x3h6dFBdu1O6l87.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            9 => 
            array (
                'id_kamar' => 10,
                'nomor_kamar' => 'A10',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 7,
                'gambar' => 'kamar/hSW8BbbZOVGuaFXYdDYuiVbDUa9nuQAH24mjTGSb.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            10 => 
            array (
                'id_kamar' => 11,
                'nomor_kamar' => 'B1',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 12,
                'gambar' => 'kamar/IGZja0e5Q5bjRKgacIQI5wAwyXjPl77KkI6dZwyS.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            11 => 
            array (
                'id_kamar' => 12,
                'nomor_kamar' => 'B2',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 13,
                'gambar' => 'kamar/DU6byVevthq3VNp1ss37fXRwe7emU6zzDdQfyqzK.jpg',
                'spesifikasi' => 'Ukuran 3x4m, Menghadap Jendela',
                'fasilitas' => 'Kasur, Lemari Pakaian, Meja, Kursi, Kopas',
            ),
            12 => 
            array (
                'id_kamar' => 13,
                'nomor_kamar' => 'B3',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 14,
                'gambar' => 'kamar/heuGJejaDuDyhX8WEb0LhNya0rX0UVZYsAzdnUwV.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            13 => 
            array (
                'id_kamar' => 14,
                'nomor_kamar' => 'B4',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 15,
                'gambar' => 'kamar/PQ6ccbEpX3P4UT2FEtuECFBQzPx0EGvEfnq0QRq6.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            14 => 
            array (
                'id_kamar' => 15,
                'nomor_kamar' => 'B5',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 6,
                'gambar' => 'kamar/ETQw8ACcjXA3Unxg8CfYfGEygwRAKDC7KWe4KcSI.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            15 => 
            array (
                'id_kamar' => 16,
                'nomor_kamar' => 'B6',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 5,
                'gambar' => 'kamar/eJtdyBmNKUE74Jy7RHfWH8Xaf2uIQ8gUPPEywlI5.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            16 => 
            array (
                'id_kamar' => 17,
                'nomor_kamar' => 'B7',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Terisi',
                'urutan' => 4,
                'gambar' => 'kamar/Z7apHXBL4UrR9y3oP4zlfF4uWWXjTDlsvCxSQvaa.jpg',
                'spesifikasi' => 'Ukuran 3x4m, Jendela hadap luar',
                'fasilitas' => 'Kasur, Lemari Pakaian, Kipas, Meja',
            ),
            17 => 
            array (
                'id_kamar' => 18,
                'nomor_kamar' => 'B8',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Terisi',
                'urutan' => 3,
                'gambar' => 'kamar/UMB0KtBR7auX09xUR5Ew5ZaXoAhVCDl6oWEqeqa8.jpg',
                'spesifikasi' => 'Ukuran 3x4m, Menghadap Jendela',
                'fasilitas' => 'Kasur, Lemari Pakaian, Kipas',
            ),
            18 => 
            array (
                'id_kamar' => 19,
                'nomor_kamar' => 'B9',
                'lantai' => '1',
                'harga' => 600000,
                'status_kamar' => 'Terisi',
                'urutan' => 2,
                'gambar' => 'kamar/arwsdpJuCyieq97lUNnvL7DrKxM74G8aZruWiZpn.jpg',
                'spesifikasi' => 'Ukuran 3x4m, Menghadap Jendela',
                'fasilitas' => 'Kasu, Lemari Pakaian, Kipas, WiFi',
            ),
            19 => 
            array (
                'id_kamar' => 20,
                'nomor_kamar' => 'B10',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Terisi',
                'urutan' => 1,
                'gambar' => 'kamar/bVQo9gRerBWboUEPVaIBgHi24yxCvpUhmEreo5zn.jpg',
                'spesifikasi' => 'Ukuran 3x4m, Menghadap Jendela',
                'fasilitas' => 'Kasur, Lemari Pakaian, Kipas',
            ),
            20 => 
            array (
                'id_kamar' => 21,
                'nomor_kamar' => 'C1',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 33,
                'gambar' => 'kamar/jD6t4CnDgs6zeUQnkpZH3frNO5sLzCwnX79wo9kH.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            21 => 
            array (
                'id_kamar' => 22,
                'nomor_kamar' => 'C2',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 32,
                'gambar' => 'kamar/PchhYDcodjELYVPz8xSLfOePm5mziPgCeUo01eCY.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            22 => 
            array (
                'id_kamar' => 23,
                'nomor_kamar' => 'C3',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 31,
                'gambar' => 'kamar/y4I2o002gFeS1l5x5G6zi7GlhjnhsCTQl1Pw2yOi.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            23 => 
            array (
                'id_kamar' => 24,
                'nomor_kamar' => 'C4',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 30,
                'gambar' => 'kamar/8Mp8NDUEMaVuz7J7c7sDRUOVWlgLCJ9WAcEy9Yqm.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            24 => 
            array (
                'id_kamar' => 25,
                'nomor_kamar' => 'C5',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 29,
                'gambar' => 'kamar/JqVuWoOoz839oXDrGAinaGHNS76IvAzAByCDZYi3.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            25 => 
            array (
                'id_kamar' => 26,
                'nomor_kamar' => 'C6',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 26,
                'gambar' => 'kamar/O4DojE755Tj5rnZJQNf3rjnOqXZdWnl9hImtU9Sr.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            26 => 
            array (
                'id_kamar' => 27,
                'nomor_kamar' => 'C7',
                'lantai' => '1',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 25,
                'gambar' => 'kamar/Xy1kBEix090r3sfZHgUNDXbJ7OMtm68Qp8UO3mUU.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            27 => 
            array (
                'id_kamar' => 28,
                'nomor_kamar' => 'A1',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 18,
                'gambar' => 'kamar/LMRTctPLiYBuZmnNE0AqPJf2SR3ZvdVe28KlUTWK.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            28 => 
            array (
                'id_kamar' => 29,
                'nomor_kamar' => 'A2',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 19,
                'gambar' => 'kamar/Mplv4NEAM1ljOTTe1v8KXM5ki0W8F893Ha8yzFsL.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            29 => 
            array (
                'id_kamar' => 30,
                'nomor_kamar' => 'A3',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 20,
                'gambar' => 'kamar/qLlYXr9hTXT2BfhdfYi1bQVXUBmITWVsPcgPpIOQ.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            30 => 
            array (
                'id_kamar' => 31,
                'nomor_kamar' => 'A4',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 21,
                'gambar' => 'kamar/phy7kFwMbGLCOH9zmqzrAQkcqq9ROcqKJrUKxeIz.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            31 => 
            array (
                'id_kamar' => 32,
                'nomor_kamar' => 'A5',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 22,
                'gambar' => 'kamar/pGOMZ79WaMJnBOrtP6Tlv20DflaUVd0SZGbfid88.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            32 => 
            array (
                'id_kamar' => 33,
                'nomor_kamar' => 'A6',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 11,
                'gambar' => 'kamar/jdGPl0gVw94KlvpiVDRawnfIY6Bm6wkFx1gN43xR.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            33 => 
            array (
                'id_kamar' => 34,
                'nomor_kamar' => 'A7',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 10,
                'gambar' => 'kamar/kB5Lr2ZS2zh87nnflwGwWgh0PoTYWiZQqoAUNFAp.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            34 => 
            array (
                'id_kamar' => 35,
                'nomor_kamar' => 'A8',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 9,
                'gambar' => 'kamar/0PGkgsjZhG9ipKG5tHty5yGY0OvjjSdWTgyj3odZ.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            35 => 
            array (
                'id_kamar' => 36,
                'nomor_kamar' => 'A9',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 8,
                'gambar' => 'kamar/jdxwrHgg9KchrASGCTavEFIchH1EjX0WT9uUiQIw.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            36 => 
            array (
                'id_kamar' => 37,
                'nomor_kamar' => 'A10',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 7,
                'gambar' => 'kamar/M6BISFvAd8XMtsSVSOkO5KuOkTfFcW5bwfJYLl8n.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            37 => 
            array (
                'id_kamar' => 38,
                'nomor_kamar' => 'B1',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 12,
                'gambar' => 'kamar/ADe2sqIX632KzCKSL7CSrQTT2qqsjtdkuGTnMnrV.jpg',
                'spesifikasi' => 'Ukuran 3x4m, Menghadap Jendela',
                'fasilitas' => 'Kasur, Lemari Pakaian, Kipas, Meja',
            ),
            38 => 
            array (
                'id_kamar' => 39,
                'nomor_kamar' => 'B2',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 13,
                'gambar' => 'kamar/poUs4518VssYCuy8YLnuvzV7vQ61GE7UUskozEwX.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            39 => 
            array (
                'id_kamar' => 40,
                'nomor_kamar' => 'B3',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 14,
                'gambar' => 'kamar/6efOw9LUzbnUtlsTdoDGBWnaZBV5LXeHLcTRS0rV.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            40 => 
            array (
                'id_kamar' => 41,
                'nomor_kamar' => 'B4',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 15,
                'gambar' => 'kamar/TJWYihOjybcukzmJ4xLJnxbF4ZeL3FNeRkRoxd5A.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            41 => 
            array (
                'id_kamar' => 42,
                'nomor_kamar' => 'B5',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 6,
                'gambar' => 'kamar/CIQsNFxIaKxG6ylXTKxSWFtiCl5n7sy5CoYro62Q.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            42 => 
            array (
                'id_kamar' => 43,
                'nomor_kamar' => 'B6',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 5,
                'gambar' => 'kamar/MTJ0ZQJfhMW1zD2FgSM53rysV4ua7CTS7880vvkX.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            43 => 
            array (
                'id_kamar' => 44,
                'nomor_kamar' => 'B7',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 4,
                'gambar' => 'kamar/O0BrKjIbyd45RtDDgQuOJFFGVNeM5hrvzYPjCeGM.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            44 => 
            array (
                'id_kamar' => 45,
                'nomor_kamar' => 'B8',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 3,
                'gambar' => 'kamar/WBFF3rP19sRw4Freq5mhCNG77DZmK3qqK6VX0Q2D.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            45 => 
            array (
                'id_kamar' => 46,
                'nomor_kamar' => 'B9',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 2,
                'gambar' => 'kamar/WxGTOF2I9EKt6xGyqusxQT36pt0Q6owrONEws1Ha.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            46 => 
            array (
                'id_kamar' => 47,
                'nomor_kamar' => 'B10',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 1,
                'gambar' => 'kamar/LGrJ1o8DSqxfxkU1pjUVPvXOGueZDmVeDndBHSIQ.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            47 => 
            array (
                'id_kamar' => 48,
                'nomor_kamar' => 'C1',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 33,
                'gambar' => 'kamar/prZvBjO3KoaqVozKB1SHKAuUK7odkIRnRcRPH1Ov.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            48 => 
            array (
                'id_kamar' => 49,
                'nomor_kamar' => 'C2',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 32,
                'gambar' => 'kamar/ubTcPGu0R8NNArioQ7Mo6AcBPWijd2GYCFyJ0JQ6.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            49 => 
            array (
                'id_kamar' => 50,
                'nomor_kamar' => 'C3',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 31,
                'gambar' => 'kamar/QmKXJgatMDY9cdF00wI7GP4baTBTarnZErcPfE5J.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            50 => 
            array (
                'id_kamar' => 51,
                'nomor_kamar' => 'C4',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 30,
                'gambar' => 'kamar/ua3SmZ8aYgIeSjFxMGY8MsQ1wsmfWRP2VgxOtHhX.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            51 => 
            array (
                'id_kamar' => 52,
                'nomor_kamar' => 'C5',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 29,
                'gambar' => 'kamar/4K8DDB28n9tIw91OUTCajSWYvCujYPJ27aWmUD76.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
            52 => 
            array (
                'id_kamar' => 53,
                'nomor_kamar' => 'C6',
                'lantai' => '2',
                'harga' => 500000,
                'status_kamar' => 'Tersedia',
                'urutan' => 26,
                'gambar' => 'kamar/jxMSSQmvn9vsMm2uCOsfIqcAWAukZM00RChncE6h.jpg',
                'spesifikasi' => NULL,
                'fasilitas' => NULL,
            ),
        ));
        
        
    }
}