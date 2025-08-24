<?php

use Carbon\Carbon;
use App\Models\Scraping;
use App\Models\ZoningType;
use Illuminate\Database\Seeder;
use App\Models\PropertyClassification;
use Illuminate\Support\Facades\Schema;

class ScrapingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function percentToDecimal($value){
        $result = (float) $value / 100.00;
        return (float) $result;
    }

    public function run()
    {
        // All delete.
        Schema::disableForeignKeyConstraints();
        Scraping::truncate();
        Schema::enableForeignKeyConstraints();
        $Scraping = new Scraping();
        $Scraping->insert([
            [
                // 'price'                     => '1000',
                // 'land_status'                  => 'dummy land_status',
                'location'                  => 'dummy location',
                'traffic'                   => 'dummy static',
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
                'zoning_types_id'                   => ZoningType::all()->pluck('id')->random(),
                'property_classifications_id'       => PropertyClassification::all()->pluck('id')->random(),
                'building_land_ratio'               => $this->percentToDecimal(rand(10, 100)),
                'floor_land_ratio'                  => $this->percentToDecimal(rand(10, 100)),

            ],
            [
                // 'price'                     => '2000',
                // 'land_status'                  => '2 dummy land_status',
                'location'                  => '2 dummy location',
                'traffic'                   => '2 dummy static',
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
                'zoning_types_id'                   => ZoningType::all()->pluck('id')->random(),
                'property_classifications_id'       => PropertyClassification::all()->pluck('id')->random(),
                'building_land_ratio'               => $this->percentToDecimal(rand(10, 100)),
                'floor_land_ratio'                  => $this->percentToDecimal(rand(10, 100)),

            ],
            [
                // 'price'                     => '3000',
                // 'land_status'                  => '3 dummy land_status',
                'location'                  => '3 dummy location',
                'traffic'                   => '3 dummy static',
                'created_at'                => Carbon::now(),
                'updated_at'                => Carbon::now(),
                'zoning_types_id'                   => ZoningType::all()->pluck('id')->random(),
                'property_classifications_id'       => PropertyClassification::all()->pluck('id')->random(),
                'building_land_ratio'               => $this->percentToDecimal(rand(10, 100)),
                'floor_land_ratio'                  => $this->percentToDecimal(rand(10, 100)),

            ],
        ]);
    }
}
