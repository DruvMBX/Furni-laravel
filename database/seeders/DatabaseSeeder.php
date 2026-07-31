<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{

    public function run(): void
    {


        User::create([

            'name' => 'Tushar',

            'email' => 'Tushar@gmail.com',

            'password' => Hash::make('12345678'),

        ]);


    }

}