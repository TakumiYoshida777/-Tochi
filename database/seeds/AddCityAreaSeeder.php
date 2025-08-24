<?php

use App\Models\CitiesAreas;
use Illuminate\Database\Seeder;

class AddCityAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CitiesAreas::create([
            'display_name'      => 'あゆみ野',
            'cities_id'         => 267,
            'display_name_kana' => 'あゆみの',
            'group_line_id'     => 1
        ]);
    }
}
