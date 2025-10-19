<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        \DB::table('users')->delete();

        \DB::table('users')->insert(array (
            0 =>
            array (
                'id' => 3,
                'name' => 'Vendor',
                'email' => 'user@store.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$8L.Y8.9IFvFdUtt/e2xt2ei38pU6VVZv5CpCJlotZNWchLXIokTvW',
                'isAdmin' => 0,
                'remember_token' => NULL,
                'created_at' => '2024-01-28 15:29:33',
                'updated_at' => '2024-01-28 15:29:33',
            ),
        ));
    }
}
