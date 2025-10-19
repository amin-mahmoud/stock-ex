<?php

namespace Database\Seeders;

use App\Classes\Abilities;
use App\Enums\DefaultRuleEnum;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Silber\Bouncer\BouncerFacade as Bouncer;

class AdminsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        $abilities = collect(Abilities::PERMISSIONS)->pluck('key.value')->toArray();

        \DB::table('admins')->delete();

        \DB::table('admins')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Admin',
                'email' => 'admin@store.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$zDkQqxG6wEivWPPvECRme.qRfgZCsNtYaQl0BAu0EQZJCF0XCi./u',
                'remember_token' => NULL,
            ),
            1 =>
                array (
                    'id' => 2,
                    'name' => 'Admin',
                    'email' => 'admin@stock-tech.com',
                    'email_verified_at' => NULL,
                    'password' => '$2y$12$LBzV/fzBpgCA1N6xYxu4UeyLqLOkuMTJa.553kKnympKiRpfLa7.C',
                    'remember_token' => NULL,
                ),
        ));



        $admin = Admin::first();

         Bouncer::assign(DefaultRuleEnum::ADMIN->value)->to($admin);


    }
}
