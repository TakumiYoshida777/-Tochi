<?php

use App\Models\City;
use Illuminate\Database\Seeder;

class ChangeCityPrefectureAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // seeder to change prefecture area id to 石巻エリア (46000)
        City::where('name', 'LIKE', '%石巻%')->orWhere('name', 'LIKE', '%東松島%')->update([
            'prefecture_area_id' => 46000,
        ]);
    }
}
