<?php

use App\Models\ListConsiderAmount;
use App\Models\ListLandArea;
use App\Models\LpProperty;
use App\Models\Prefecture;
use App\Models\Town;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Schema;

class LpPropertySeeder extends Seeder
{
    private $min = 0;
    private $max = 0;
    private $min_land = 0;
    private $max_land = 0;

    public function min_price()
    {
        $min_price = ListConsiderAmount::inRandomOrder()->first();
        $this->min = $min_price->value;
        return $this->min;
    }

    public function max_price($min_price)
    {
        $max_price = ListConsiderAmount::where('value', '>=', $min_price)->inRandomOrder()->first();
        $this->max = $max_price->value;
        return $this->max;
    }

    public function min_land()
    {
        $min_land = ListLandArea::inRandomOrder()->first();
        $this->min_land = $min_land->value;
        return $this->min_land;
    }

    public function max_land($min_lands)
    {
        $max_land = ListLandArea::where('value', '>=', $min_lands)->inRandomOrder()->first();
        $this->max_land = $max_land->value;
        return $this->max_land;
    }
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // LpProperty::truncate();
        Schema::disableForeignKeyConstraints();
        LpProperty::truncate();
        Schema::enableForeignKeyConstraints();
        // factory(LpProperty::class, 50)->create();
        $scrapingType = array("100", "200", "300");
        $propertyStatus = array("1", "2", "3", "4");
        $propertyConvert = array("0", "100", "200", "300", "999");
        $faker = Faker::create();        

        $counter = 0;
        $prefecture = Prefecture::where('id', 2)->first();
        $town = Town::with('city')->where('cities_id', 262)->get();
        $namePrefecture = $prefecture->name;
        foreach ($town as $keyCity => $valueCity) {
            $nameTown = $valueCity->name;
            $nameCity = $valueCity->city->name;
            foreach ($town as $keyTowns => $valueTown) {
                $nameTown = $valueTown->name;
                $address['fulllocation'][] = $namePrefecture . $nameCity . $nameTown;
            }
        }

        $dataLocation = array_rand($address['fulllocation'], 100);
        foreach ($dataLocation as $key => $value) {
            for ($x = 0; $x <= 15; $x++) {
                $counter++;
                $Property = new LpProperty();
                if (rand(0, 1) == 1) {
                    $Property->insert([
                        'id'                             => $counter,
                        'lp_scrapings_id'                => rand(1, 3),
                        'lp_property_scraping_type_id'   => $scrapingType[array_rand($scrapingType)],
                        'lp_property_status_id'          => $propertyStatus[array_rand($propertyStatus)],
                        'lp_property_convert_status_id'  => $propertyConvert[array_rand($propertyConvert)],
                        'property_no'                    => rand(1, 100),
                        // 'scraping_id'                    => rand(1, 3),
                        // 'scraping_type_id'               => $scrapingType[array_rand($scrapingType)],
                        'location'                       => $address['fulllocation'][$value],
                        'minimum_price'                      => $this->min_price(),
                        'maximum_price'                      => $this->max_price($this->min),
                        'minimum_land_area'                 => $this->min_land(),
                        'maximum_land_area'                 => $this->max_land($this->min_land),
                        'building_area'                  => $faker->randomFloat(6, 0, 5),
                        'building_age'                   => $faker->numberBetween(100, 500),
                        'house_layout'                   => '渚 里佳',
                        'connecting_road'                => '秋田県田中市南区笹田町10-5-1',
                        'contracted_years'               => Carbon::now(),
                        'publish_date'                   => Carbon::now(),
                        'traffic'                        => '山梨県杉山市南区伊藤町7-2-7',
                        'created_at'                     => Carbon::now(),
                        'updated_at'                     => Carbon::now(),
                    ]);
                } else {
                    $Property->insert([
                        'id'                             => $counter,
                        'lp_scrapings_id'                => rand(1, 3),
                        'lp_property_scraping_type_id'   => $scrapingType[array_rand($scrapingType)],
                        'lp_property_status_id'          => $propertyStatus[array_rand($propertyStatus)],
                        'lp_property_convert_status_id'  => $propertyConvert[array_rand($propertyConvert)],
                        'property_no'                    => rand(1, 100),
                        // 'scraping_id'                    => rand(1, 3),
                        // 'scraping_type_id'               => $scrapingType[array_rand($scrapingType)],
                        'location'                       => $address['fulllocation'][$value],
                        'minimum_price'                      => $this->min_price(),
                        'maximum_price'                      => $this->max_price($this->min),
                        'minimum_land_area'                 => $this->min_land(),
                        'maximum_land_area'                 => $this->max_land($this->min_land),
                        'building_area'                  => $faker->randomFloat(6, 0, 5),
                        'building_age'                   => $faker->numberBetween(100, 500),
                        'house_layout'                   => '渚 里佳',
                        'connecting_road'                => '秋田県田中市南区笹田町10-5-1',
                        'contracted_years'               => Carbon::now(),
                        'publish_date'                   => Carbon::now(),
                        'traffic'                        => '山梨県杉山市南区伊藤町7-2-7',
                        'created_at'                     => Carbon::now(),
                        'updated_at'                     => Carbon::now(),
                    ]);
                }
            }
        }
    }
}
