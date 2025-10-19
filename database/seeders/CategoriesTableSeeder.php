<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('categories')->delete();
        
        \DB::table('categories')->insert(array (
            0 => 
            array (
                'id' => 7,
                'parent_id' => NULL,
                'name' => '{"en":"Tablet","ar":"\\u062a\\u0627\\u0628\\u0644\\u062a"}',
                'image' => 'public/category-images/vBzgyk5RCFqrNBcXvDIJ6mkQRHXdUn2D9vefNeUF.png',
                'slug' => 'tablt',
                'published' => 1,
                'created_at' => '2024-01-28 15:31:05',
                'updated_at' => '2024-02-03 18:55:22',
            ),
            1 => 
            array (
                'id' => 8,
                'parent_id' => NULL,
                'name' => '{"en":"Smart Phone","ar":"\\u0627\\u0644\\u0647\\u0648\\u0627\\u062a\\u0641 \\u0627\\u0644\\u0630\\u0643\\u064a\\u0629"}',
                'image' => 'public/category-images/ccVKhIYjyfU4kyukfyazEufxuGwlSafPq2JjIAa9.png',
                'slug' => 'alhoatf-althky',
                'published' => 1,
                'created_at' => '2024-01-28 15:31:21',
                'updated_at' => '2024-02-03 18:55:48',
            ),
            2 => 
            array (
                'id' => 9,
                'parent_id' => NULL,
                'name' => '{"en":"Laptop","ar":"\\u0644\\u0627\\u0628\\u062a\\u0648\\u0628"}',
                'image' => 'public/category-images/QEdDoLot4qzUM9m7qimqfInWYFvyFhezookaipMg.png',
                'slug' => 'labtob',
                'published' => 1,
                'created_at' => '2024-01-28 15:31:33',
                'updated_at' => '2024-02-03 18:55:59',
            ),
            3 => 
            array (
                'id' => 10,
                'parent_id' => NULL,
                'name' => '{"en":"Accessories","ar":"\\u0625\\u0643\\u0633\\u0633\\u0648\\u0627\\u0631\\u0627\\u062a"}',
                'image' => 'public/category-images/Mq1CPSNBotYOxqv48cIYn5H5pITW36kyRVRsp2QG.jpg',
                'slug' => 'akssoarat',
                'published' => 1,
                'created_at' => '2024-01-31 12:19:36',
                'updated_at' => '2024-02-03 18:56:16',
            ),
        ));
        
        
    }
}