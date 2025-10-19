<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserAddressesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('user_addresses')->delete();
        
        \DB::table('user_addresses')->insert(array (
            0 => 
            array (
                'id' => 1,
                'type' => 'Home',
                'address1' => 'Missouri 43
',
                'address2' => 'Missouri 43
Missouri 43
',
                'city' => 'Southwest City
',
                'state' => 'Egypt',
                'zipcode' => '64863',
                'isMain' => 0,
                'country_code' => 'EG',
                'user_id' => 3,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
        
        
    }
}