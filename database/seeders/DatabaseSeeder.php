<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         User::create([ 
            'nama' => 'Firdaus', 
            'email' => 'firdaus1@gmail.com', 
            'role' => '0',  
            'hp' => '087871780272', 
            'password' => bcrypt('nauval1'), 
        ]); 
         User::create([ 
            'nama' => 'Ima', 
            'email' => 'ima1@gmail.com', 
            'role' => '1',  
            'hp' => '087871780278', 
            'password' => bcrypt('ima1'), 
        ]); 
         User::create([ 
            'nama' => 'Olis', 
            'email' => 'olis1@gmail.com', 
            'role' => '1',  
            'hp' => '087871780271', 
            'password' => bcrypt('sri123'), 
        ]); 
         User::create([ 
            'nama' => 'Dinda', 
            'email' => 'dinda1@gmail.com', 
            'role' => '1',  
            'hp' => '087871780279', 
            'password' => bcrypt('dinda1'), 
        ]); 
         User::create([ 
            'nama' => 'Nasa', 
            'email' => 'nasa1@gmail.com', 
            'role' => '0',  
            'hp' => '087871780273', 
            'password' => bcrypt('mirna1'), 
        ]); 
         User::create([ 
            'nama' => 'Intan', 
            'email' => 'intan1@gmail.com', 
            'role' => '0',  
            'hp' => '087871780274', 
            'password' => bcrypt('zahro1'), 
        ]); 
         User::create([ 
            'nama' => 'Anin', 
            'email' => 'anin1@gmail.com', 
            'role' => '0',  
            'hp' => '087871780275', 
            'password' => bcrypt('eka1'), 
        ]); 
    } 
    
}
