<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            // admin
            [
                'name'=>'Admin',
                'email'=>'admin@gmail.com',
                'phone'=>'0621069535',
                'status'=>'active',
                'role'=>'admin',
                'created_at'=>'2025-07-16 17:44:52',
                'password'=>Hash::make('1234'),
            ],


            // agoromist
            [
                'name'=>'agronomist',
                'email'=>'agronomist@gmail.com',
                'phone'=>'0621069537',
                'status'=>'active',
                'role'=>'agronomist',
                'created_at'=>'2025-07-16 17:44:52',
                'password'=>Hash::make('1234'),
            ],

              // Normal User
            [
                'name'=>'user',
                'email'=>'user@gmail.com',
                'phone'=>'0621069598',
                'status'=>'active',
                'role'=>'user',
                'created_at'=>'2025-07-16 17:44:52',
                'password'=>Hash::make('1234'),
            ],

        ]);
    }
}
