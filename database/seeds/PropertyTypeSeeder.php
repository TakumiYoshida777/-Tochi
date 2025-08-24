<?php

use App\Models\PropertyType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PropertyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Added 2021/10/01
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        PropertyType::truncate();
        Schema::enableForeignKeyConstraints();
        $PropertyType = new PropertyType();
        $PropertyType->insert([
            [
                'id'    => 1,
                'label' => '土地' //JUST_LAND
            ],
            [
                'id'    => 2,
                'label' => '新築建売' //NEW_HOUSE
            ],
            [
                'id'    => 3,
                'label' => '中古住宅' //SECOND_HAND_HOUSE
            ],
        ]);
    }
}
