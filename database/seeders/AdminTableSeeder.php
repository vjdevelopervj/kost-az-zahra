<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdminTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('admin')->delete();
        
        \DB::table('admin')->insert(array (
            0 => 
            array (
                'id_admin' => 1,
                'nama_admin' => 'Developer',
                'username' => 'developer',
                'password' => '$2y$10$DVK1BJNdthZTHZP..VXDXun7OY/2jBs98HZWteKz3G8ShG261jb9.',
            ),
            1 => 
            array (
                'id_admin' => 2,
                'nama_admin' => 'Nabila',
                'username' => 'nabila',
                'password' => '$2y$12$AI8Z4bGEdxmqwOUkjUpRNuMhuw9RsGw2JbihM/oZS3YmQFmMm9Spa',
            ),
        ));
        
        
    }
}