<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BrandsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('brands')->delete();
        
        \DB::table('brands')->insert(array (
            0 => 
            array (
                'id' => 7,
                'name' => '{"en":"Apple","ar":"\\u0623\\u0628\\u0644"}',
                'slug' => 'abl',
                'image' => 'public/brands-images/xiZ1MLcBq3ofvSnVtfWkPndwVOC0gLgwuyVgUCnw.png',
                'published' => 1,
                'created_at' => '2024-01-28 15:31:54',
                'updated_at' => '2024-02-03 18:48:51',
            ),
            1 => 
            array (
                'id' => 8,
                'name' => '{"en":"Samsung","ar":"\\u0633\\u0627\\u0645\\u0633\\u0648\\u0646\\u062c"}',
                'slug' => 'samsong',
                'image' => 'public/brands-images/OCeH6Zxyq8PBrf3y2B77ZfvEDlVQ8qSUHtqYiv8j.png',
                'published' => 1,
                'created_at' => '2024-01-28 15:32:09',
                'updated_at' => '2024-02-03 18:49:17',
            ),
            2 => 
            array (
                'id' => 9,
                'name' => '{"en":"Toshiba","ar":"\\u062a\\u0648\\u0634\\u064a\\u0628\\u0627"}',
                'slug' => 'toshyba',
                'image' => 'public/brands-images/D1UqFUokNdrumYQ6LoX5oNbeXxFeYne6y2zD50jW.png',
                'published' => 1,
                'created_at' => '2024-01-28 15:33:08',
                'updated_at' => '2024-02-03 18:49:44',
            ),
        ));
        
        
    }
}