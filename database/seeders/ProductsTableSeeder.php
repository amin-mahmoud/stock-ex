<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('products')->delete();
        
        \DB::table('products')->insert(array (
            0 => 
            array (
                'id' => 1,
                'title' => '{"ar":"\\u0633\\u0627\\u0645\\u0633\\u0648\\u0646\\u062c \\u062c\\u0627\\u0644\\u0627\\u0643\\u0633\\u064a A14 \\u062b\\u0646\\u0627\\u0626\\u064a \\u0627\\u0644\\u0634\\u0631\\u064a\\u062d\\u0629","en":"Samsung Galaxy A14 Dual SIM"}',
                'short_description' => '{"ar":"128 \\u062c\\u064a\\u062c\\u0627\\u060c 4 \\u062c\\u064a\\u062c\\u0627 \\u0631\\u0627\\u0645\\u060c \\u0634\\u0628\\u0643\\u0629 \\u0627\\u0644\\u062c\\u064a\\u0644 \\u0627\\u0644\\u0631\\u0627\\u0628\\u0639 \\u0627\\u0644 \\u062a\\u064a \\u0627\\u064a\\u060c \\u0627\\u0633\\u0648\\u062f - \\u0646\\u0633\\u062e\\u0629 \\u0645\\u062d\\u0644\\u064a\\u0629 \\u0645\\u0639 \\u063a\\u0637\\u0627\\u0621 \\u062e\\u0644\\u0641\\u064a \\u0648\\u0648\\u0627\\u0642\\u064a \\u0634\\u0627\\u0634\\u0629 \\u0644\\u0647\\u0627\\u062a\\u0641 \\u062c\\u0627\\u0644\\u0627\\u0643\\u0633\\u064a A14 - \\u0634\\u0641\\u0627\\u0641","en":"128GB, 4GB RAM, 4G LTE, Black - Local Version with Back Cover and Screen Protector for Galaxy A14 - Transparent"}',
                'slug' => 'samsong-galaksy-a14-thnayy-alshryh',
                'quantity' => 0,
                'description' => '{"ar":"\\u0633\\u0627\\u0645\\u0633\\u0648\\u0646\\u062c \\u062c\\u0627\\u0644\\u0627\\u0643\\u0633\\u064a A14 \\u0628\\u0634\\u0631\\u064a\\u062d\\u062a\\u064a \\u0627\\u062a\\u0635\\u0627\\u0644\\u060c 128 \\u062c\\u064a\\u062c\\u0627\\u060c 4 \\u062c\\u064a\\u062c\\u0627 \\u0631\\u0627\\u0645\\u060c \\u0634\\u0628\\u0643\\u0629 \\u0627\\u0644\\u062c\\u064a\\u0644 \\u0627\\u0644\\u0631\\u0627\\u0628\\u0639 \\u0627\\u0644 \\u062a\\u064a \\u0627\\u064a\\u060c \\u0627\\u0633\\u0648\\u062f - \\u0646\\u0633\\u062e\\u0629 \\u0645\\u062d\\u0644\\u064a\\u0629 \\u0645\\u0639 \\u063a\\u0637\\u0627\\u0621 \\u062e\\u0644\\u0641\\u064a \\u0648\\u0648\\u0627\\u0642\\u064a \\u0634\\u0627\\u0634\\u0629 \\u0644\\u062c\\u0627\\u0644\\u0627\\u0643\\u0633\\u064a A14 - \\u0634\\u0641\\u0627\\u0641","en":"Samsung Galaxy A14 Dual SIM, 128GB, 4GB RAM, 4G LTE, Black - Local Version with Back Cover and Screen Protector for Galaxy A14 - Transparent"}',
                'published' => 1,
                'inStock' => 1,
                'price' => '1200.00',
                'min_per_order' => 5,
                'created_by' => NULL,
                'updated_by' => NULL,
                'brand_id' => 8,
                'category_id' => 8,
                'deleted_at' => NULL,
                'deleted_by' => NULL,
                'created_at' => '2024-02-19 07:44:38',
                'updated_at' => '2024-02-19 07:59:03',
            ),
            1 => 
            array (
                'id' => 2,
                'title' => '{"ar":"\\u062a\\u0627\\u0628\\u0644\\u062a \\u0644\\u064a\\u0646\\u0648\\u0641\\u0648 M7 ZA570134EG","en":"Lenovo M7 ZA570134EG Tablet"}',
                'short_description' => '{"ar":"\\u062a\\u0627\\u0628\\u0644\\u062a \\u0644\\u064a\\u0646\\u0648\\u0641\\u0648 M7 ZA570134EG\\u060c \\u0634\\u0627\\u0634\\u0629 7 \\u0628\\u0648\\u0635\\u0629\\u060c 32 \\u062c\\u064a\\u062c\\u0627\\u060c 2 \\u062c\\u064a\\u062c\\u0627 \\u0631\\u0627\\u0645\\u060c \\u0634\\u0628\\u0643\\u0629 \\u0627\\u0644\\u062c\\u064a\\u0644 \\u0627\\u0644\\u0631\\u0627\\u0628\\u0639 \\u0627\\u0644 \\u062a\\u064a \\u0627\\u064a - \\u0631\\u0645\\u0627\\u062f\\u064a \\u0627\\u064a\\u0631\\u0648\\u0646","en":"Lenovo M7 ZA570134EG Tablet, 7 Inch, 32GB, 2GB RAM, 4G LTE - Iron Grey"}',
                'slug' => 'tablt-lynofo-m7-za570134eg',
                'quantity' => 0,
                'description' => '{"ar":"\\u062a\\u0627\\u0628\\u0644\\u062a \\u0644\\u064a\\u0646\\u0648\\u0641\\u0648 M7 ZA570134EG\\u060c \\u0634\\u0627\\u0634\\u0629 7 \\u0628\\u0648\\u0635\\u0629\\u060c 32 \\u062c\\u064a\\u062c\\u0627\\u060c 2 \\u062c\\u064a\\u062c\\u0627 \\u0631\\u0627\\u0645\\u060c \\u0634\\u0628\\u0643\\u0629 \\u0627\\u0644\\u062c\\u064a\\u0644 \\u0627\\u0644\\u0631\\u0627\\u0628\\u0639 \\u0627\\u0644 \\u062a\\u064a \\u0627\\u064a - \\u0631\\u0645\\u0627\\u062f\\u064a \\u0627\\u064a\\u0631\\u0648\\u0646","en":"Lenovo M7 ZA570134EG Tablet, 7 Inch, 32GB, 2GB RAM, 4G LTE - Iron Grey"}',
                'published' => 1,
                'inStock' => 1,
                'price' => '2500.00',
                'min_per_order' => 5,
                'created_by' => NULL,
                'updated_by' => NULL,
                'brand_id' => 8,
                'category_id' => 7,
                'deleted_at' => NULL,
                'deleted_by' => NULL,
                'created_at' => '2024-02-19 07:51:14',
                'updated_at' => '2024-02-19 07:58:26',
            ),
            2 => 
            array (
                'id' => 3,
                'title' => '{"ar":"\\u0644\\u0627\\u0628 \\u062a\\u0648\\u0628 \\u0644\\u064a\\u0646\\u0648\\u0641\\u0648 \\u0627\\u064a\\u062f\\u064a\\u0627 \\u0628\\u0627\\u062f 1 15IGL7 82V700F5ED","en":"Lenovo IdeaPad 1 15IGL7 82V700F5ED Laptop"}',
                'short_description' => '{"ar":"\\u0644\\u0627\\u0628 \\u062a\\u0648\\u0628 \\u0644\\u064a\\u0646\\u0648\\u0641\\u0648 \\u0627\\u064a\\u062f\\u064a\\u0627 \\u0628\\u0627\\u062f 1 15IGL7 82V700F5ED\\u060c \\u0627\\u0646\\u062a\\u0644 \\u0633\\u064a\\u0644\\u064a\\u0631\\u0648\\u0646 N4020\\u060c \\u0634\\u0627\\u0634\\u0629 15.6 \\u0628\\u0648\\u0635\\u0629 \\u0641\\u0644 \\u0627\\u062a\\u0634 \\u062f\\u064a\\u060c 256 \\u062c\\u064a\\u062c\\u0627 \\u0627\\u0633 \\u0627\\u0633 \\u062f\\u064a\\u060c 4 \\u062c\\u064a\\u062c\\u0627 \\u0631\\u0627\\u0645","en":"Lenovo IdeaPad 1 15IGL7 82V700F5ED Laptop, Intel Celeron N4020, 15.6 Inch FHD Display, 256GB SSD, 4GB RAM, Integrated Intel UHD Graphics 600,"}',
                'slug' => 'lab-tob-lynofo-aydya-bad-1-15igl7-82v700f5ed',
                'quantity' => 0,
                'description' => '{"ar":"\\u0644\\u0627\\u0628 \\u062a\\u0648\\u0628 \\u0644\\u064a\\u0646\\u0648\\u0641\\u0648 \\u0627\\u064a\\u062f\\u064a\\u0627 \\u0628\\u0627\\u062f 1 15IGL7 82V700F5ED\\u060c \\u0627\\u0646\\u062a\\u0644 \\u0633\\u064a\\u0644\\u064a\\u0631\\u0648\\u0646 N4020\\u060c \\u0634\\u0627\\u0634\\u0629 15.6 \\u0628\\u0648\\u0635\\u0629 \\u0641\\u0644 \\u0627\\u062a\\u0634 \\u062f\\u064a\\u060c 256 \\u062c\\u064a\\u062c\\u0627 \\u0627\\u0633 \\u0627\\u0633 \\u062f\\u064a\\u060c 4 \\u062c\\u064a\\u062c\\u0627 \\u0631\\u0627\\u0645\\u060c \\u0628\\u0637\\u0627\\u0642\\u0629 \\u0631\\u0633\\u0648\\u0645\\u0627\\u062a \\u0627\\u0646\\u062a\\u0644 \\u0627\\u0644\\u062a\\u0631\\u0627 \\u0627\\u062a\\u0634 \\u062f\\u064a 600 \\u0645\\u062f\\u0645\\u062c\\u0629\\u060c \\u0641\\u0631\\u064a \\u062f\\u0648\\u0633 - \\u0627\\u0632\\u0631\\u0642 \\u0647\\u0627\\u0628\\u064a \\u0645\\u0639 \\u062d\\u0642\\u064a\\u0628\\u0629 \\u0647\\u062f\\u064a\\u0629","en":"Lenovo IdeaPad 1 15IGL7 82V700F5ED Laptop, Intel Celeron N4020, 15.6 Inch FHD Display, 256GB SSD, 4GB RAM, Integrated Intel UHD Graphics 600, FreeDos - Abyss Blue with Gift Bag"}',
                'published' => 1,
                'inStock' => 1,
                'price' => '3000.00',
                'min_per_order' => 5,
                'created_by' => NULL,
                'updated_by' => NULL,
                'brand_id' => 9,
                'category_id' => 9,
                'deleted_at' => NULL,
                'deleted_by' => NULL,
                'created_at' => '2024-02-19 07:54:13',
                'updated_at' => '2024-02-19 07:57:48',
            ),
            3 => 
            array (
                'id' => 4,
                'title' => '{"ar":"\\u0633\\u0645\\u0627\\u0639\\u0627\\u062a \\u0631\\u0623\\u0633 \\u0633\\u0644\\u0643\\u064a\\u0629 \\u0648\\u0644\\u0627\\u0633\\u0644\\u0643\\u064a\\u0629 \\u0641\\u0648\\u0642 \\u0627\\u0644\\u0623\\u0630\\u0646","en":"Wired and Wireless Over Ear Headphones"}',
                'short_description' => '{"ar":"\\u0633\\u0645\\u0627\\u0639\\u0627\\u062a \\u0631\\u0623\\u0633 \\u0633\\u0644\\u0643\\u064a\\u0629 \\u0648\\u0644\\u0627\\u0633\\u0644\\u0643\\u064a\\u0629 \\u0645\\u0646 \\u0643\\u0627\\u062a\\u060c \\u0627\\u0633\\u0648\\u062f - P47M","en":"Cat Wired and Wireless Over Ear Headphones, Black - P47M"}',
                'slug' => 'smaaaat-ras-slky-olaslky-fok-alathn',
                'quantity' => 0,
                'description' => '{"ar":"\\u0633\\u0645\\u0627\\u0639\\u0627\\u062a \\u0631\\u0623\\u0633 \\u0633\\u0644\\u0643\\u064a\\u0629 \\u0648\\u0644\\u0627\\u0633\\u0644\\u0643\\u064a\\u0629 \\u0645\\u0646 \\u0643\\u0627\\u062a\\u060c \\u0627\\u0633\\u0648\\u062f - P47M","en":"Cat Wired and Wireless Over Ear Headphones, Black - P47M"}',
                'published' => 1,
                'inStock' => 1,
                'price' => '750.00',
                'min_per_order' => 5,
                'created_by' => NULL,
                'updated_by' => NULL,
                'brand_id' => 8,
                'category_id' => 10,
                'deleted_at' => NULL,
                'deleted_by' => NULL,
                'created_at' => '2024-02-19 07:56:20',
                'updated_at' => '2024-02-19 07:57:03',
            ),
        ));
        
        
    }
}