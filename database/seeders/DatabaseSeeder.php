<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $dataNewAdmin = [
            'nik'       => '123456',
            'name'      => 'Columbina',
            'jeniskelamin'  => 'Perempuan',
            'alamat'        => 'Jl. Indonesia raya',
            'notelepon'     => '089765435467',
            'role'          => 'Admin',
            'email'         => 'columbina@gmail.com',
            'password'      => bcrypt('123456')
        ];
        User::create($dataNewAdmin);
    }
}
