<?php

use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TestingPropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'property_statuses_id' => 2,
                'is_bug_report' => 0,
                'is_all_customers_about_limited_publish' => 0,
                'property_types_id' => rand(1, 1),
                'property_scraping_type_id' => 200,
                'property_convert_status_id' => 200,
                'location' => '宮城県仙台市青葉区台原六丁目',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'property_statuses_id' => 2,
                'is_bug_report' => 0,
                'is_all_customers_about_limited_publish' => 0,
                'property_types_id' => rand(1, 1),
                'property_scraping_type_id' => 200,
                'property_convert_status_id' => 200,
                'location' => '宮城県仙台市泉区泉中央三丁目',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()->subHours(3),
            ],
            [
                'property_statuses_id' => 2,
                'is_bug_report' => 0,
                'is_all_customers_about_limited_publish' => 0,
                'property_types_id' => rand(1, 1),
                'property_scraping_type_id' => 200,
                'property_convert_status_id' => 200,
                'location' => '宮城県名取市飯野坂七丁目',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'property_statuses_id' => 2,
                'is_bug_report' => 0,
                'is_all_customers_about_limited_publish' => 0,
                'property_types_id' => rand(1, 1),
                'property_scraping_type_id' => 200,
                'property_convert_status_id' => 200,
                'location' => '宮城県多賀城市高崎三丁目',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()->subDay(),
            ],
            [
                'property_statuses_id' => 2,
                'is_bug_report' => 0,
                'is_all_customers_about_limited_publish' => 0,
                'property_types_id' => rand(1, 1),
                'property_scraping_type_id' => 200,
                'property_convert_status_id' => 200,
                'location' => '宮城県大崎市三本木南谷地',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'property_statuses_id' => 2,
                'is_bug_report' => 0,
                'is_all_customers_about_limited_publish' => 0,
                'property_types_id' => rand(1, 1),
                'property_scraping_type_id' => 200,
                'property_convert_status_id' => 200,
                'location' => '宮城県東松島市矢本',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()->subDay(),
            ],
            [
                'property_statuses_id' => 2,
                'is_bug_report' => 0,
                'is_all_customers_about_limited_publish' => 0,
                'property_types_id' => rand(1, 1),
                'property_scraping_type_id' => 200,
                'property_convert_status_id' => 200,
                'location' => '宮城県角田市',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ];
        Property::insert($data);
    }
}
